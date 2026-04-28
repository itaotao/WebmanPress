<?php

namespace app\admin\controller;

use support\Request;
use support\Response;
use app\common\model\Media;
use app\common\model\MediaFile;
use app\common\model\Option;

class MediaController
{
    /**
     * 媒体库列表
     * @return Response
     */
    public function index(Request $request)
    {
        if (!current_user_can('upload_files')) {
            return get_403_response();
        }
        
        $page = $request->get('page', 1);
        $perPage = 20;
        $type = $request->get('type', 'all');
        $keyword = $request->get('keyword', '');
        $dateFilter = $request->get('date', 'all');

        // 使用 MediaFile 模型查询
        $result = MediaFile::getList([
            'page' => $page,
            'page_size' => $perPage,
            'type' => $type,
            'keyword' => $keyword,
            'date_filter' => $dateFilter
        ]);

        $media = [];
        foreach ($result['data'] as $item) {
            $media[] = [
                'id' => $item->id,
                'filename' => $item->filename,
                'original_name' => $item->original_name,
                'file_path' => $item->file_path,
                'file_url' => $item->file_url,
                'file_type' => $item->file_type,
                'mime_type' => $item->mime_type,
                'formatted_size' => $item->formatted_size,
                'upload_date' => $item->upload_date_formatted
            ];
        }

        return $this->view('media', [
            'media' => $media,
            'total' => $result['total'],
            'page' => $result['page'],
            'totalPages' => $result['total_pages'],
            'type' => $type
        ]);
    }

    /**
     * 上传媒体
     * @return Response
     */
    public function upload(Request $request)
    {
        if (!current_user_can('upload_files')) {
            return $request->isPost() ? get_403_json_response() : get_403_response();
        }
        
        if ($request->isPost()) {
            $file = $request->file('file');
            if ($file) {
                // 使用新的上传方式
                $originalName = $file->getUploadName();
                $extension = strtolower($file->getUploadExtension());
                $mimeType = $file->getUploadMimeType();
                $size = $file->getSize();

                // 验证文件大小
                $maxSize = Option::getUploadMaxFilesize();
                if ($size > $maxSize) {
                    $maxSizeMB = $maxSize / 1024 / 1024;
                    return $this->json(['success' => false, 'message' => '文件大小超过限制，最大允许 ' . $maxSizeMB . 'MB'], 400);
                }

                // 验证文件格式
                $allowedExtensions = Option::getAllowedExtensions();
                if (!in_array($extension, $allowedExtensions)) {
                    return $this->json(['success' => false, 'message' => '文件格式不允许上传'], 400);
                }

                $filename = time() . '_' . uniqid() . '.' . $extension;
                
                // 获取媒体设置，决定是否使用年月文件夹
                $useYearMonthFolders = Option::get('uploads_use_yearmonth_folders', '1');
                if ($useYearMonthFolders === '1') {
                    $uploadPath = 'uploads/' . date('Y') . '/' . date('m');
                } else {
                    $uploadPath = 'uploads';
                }
                
                $fullPath = public_path() . '/' . $uploadPath;

                if (!is_dir($fullPath)) {
                    mkdir($fullPath, 0755, true);
                }

                $fullFilePath = $fullPath . '/' . $filename;
                $file->move($fullFilePath);
                $fileUrl = '/' . $uploadPath . '/' . $filename;

                // 保存到 media_files 表
                $result = MediaFile::addRecord([
                    'filename' => $filename,
                    'original_name' => $originalName,
                    'file_path' => $uploadPath . '/' . $filename,
                    'file_url' => $fileUrl,
                    'file_size' => $size,
                    'mime_type' => $mimeType,
                    'file_ext' => $extension,
                    'uploaded_by' => 0
                ]);

                if ($result['success']) {
                    return $this->json(['success' => true, 'data' => ['id' => $result['id'], 'url' => $fileUrl]]);
                } else {
                    return $this->json(['success' => false, 'message' => $result['message']], 400);
                }
            }
        }

        return $this->view('media-upload');
    }

    /**
     * 编辑媒体
     * @param int $mediaId 媒体ID
     * @return Response
     */
    public function edit(Request $request, $mediaId)
    {
        if (!current_user_can('upload_files')) {
            return get_403_response();
        }
        
        $media = Media::getMediaItem($mediaId);
        if (!$media) {
            return $this->redirect('/admin/media');
        }

        if ($request->isPost()) {
            $data = [
                'post_title' => $request->post('post_title'),
                'post_excerpt' => $request->post('post_excerpt'),
                'post_content' => $request->post('post_content')
            ];

            Media::updateMedia($mediaId, $data);
            return $this->redirect('/admin/media');
        }

        return $this->view('media-edit', ['media' => $media]);
    }

    /**
     * 删除媒体
     * @param int $mediaId 媒体ID
     * @return Response
     */
    public function delete(Request $request, $mediaId)
    {
        if (!current_user_can('upload_files')) {
            return get_403_response();
        }
        
        $result = Media::deleteMedia($mediaId);
        if ($result['success']) {
            return $this->redirect('/admin/media');
        } else {
            return $this->json(['success' => false, 'message' => $result['message']], 400);
        }
    }

    /**
     * 获取媒体列表（API）
     * @return Response
     */
    public function getList(Request $request)
    {
        if (!current_user_can('upload_files')) {
            return get_403_json_response();
        }
        
        $params = [
            'page' => $request->get('page', 1),
            'page_size' => $request->get('page_size', 20),
            'type' => $request->get('type', 'all'),
            'keyword' => $request->get('keyword', ''),
            'date_filter' => $request->get('date_filter', 'all')
        ];

        $result = MediaFile::getList($params);
        return $this->json($result);
    }

    /**
     * 获取媒体列表（Bootstrap Table API）
     * @return Response
     */
    public function apiIndex(Request $request)
    {
        if (!current_user_can('upload_files')) {
            return get_403_json_response();
        }
        
        $page = $request->get('page', 1);
        $limit = $request->get('limit', 10);
        $search = $request->get('search', '');
        $sort = $request->get('sort', 'ID');
        $order = $request->get('order', 'desc');

        $where = [];
        if (!empty($search)) {
            $where['post_title'] = ['LIKE', '%' . $search . '%'];
        }

        $media = Media::getMedia($where, $page, $limit, '', '');
        $total = Media::getMediaCount($where, '', '');

        $rows = [];
        foreach ($media as $item) {
            $rows[] = [
                'ID' => $item['ID'],
                'post_title' => $item['post_title'],
                'post_mime_type' => $item['post_mime_type'],
                'post_date' => $item['post_date'],
                'actions' => ''
            ];
        }

        return $this->json([
            'total' => $total,
            'rows' => $rows
        ]);
    }

    /**
     * 删除媒体（Bootstrap Table API）
     * @return Response
     */
    public function apiDelete(Request $request)
    {
        if (!current_user_can('upload_files')) {
            return get_403_json_response();
        }
        
        $id = $request->post('id');
        if (empty($id)) {
            return $this->json(['success' => false, 'message' => 'ID不能为空']);
        }

        $result = Media::deleteMedia($id);
        return $this->json($result);
    }

    /**
     * 添加媒体记录（API）
     * @return Response
     */
    public function addRecord(Request $request)
    {
        if (!current_user_can('upload_files')) {
            return get_403_json_response();
        }
        
        $data = $request->post();
        $result = MediaFile::addRecord($data);

        if ($result['success']) {
            return $this->json($result);
        } else {
            return $this->json($result, 400);
        }
    }

    /**
     * 删除媒体（API）
     * @param int $id 媒体ID
     * @return Response
     */
    public function remove(Request $request, $id)
    {
        if (!current_user_can('upload_files')) {
            return get_403_json_response();
        }
        
        $result = MediaFile::remove($id);

        if ($result['success']) {
            return $this->json($result);
        } else {
            return $this->json($result, 400);
        }
    }

    /**
     * 渲染视图
     * @param string $view 视图文件路径
     * @param array $data 模板数据
     * @return Response
     */
    protected function view($view, $data = [])
    {
        ob_start();
        extract($data);
        include app_path() . '/admin/view/' . $view . '.php';
        $content = ob_get_clean();
        return new Response(200, [], $content);
    }

    /**
     * 返回 JSON 响应
     * @param array $data 响应数据
     * @param int $code HTTP 状态码
     * @return Response
     */
    protected function json($data, $code = 200)
    {
        return new Response($code, ['Content-Type' => 'application/json'], json_encode($data));
    }

    /**
     * 重定向
     * @param string $url 重定向 URL
     * @param int $code HTTP 状态码
     * @return Response
     */
    protected function redirect($url, $code = 302)
    {
        return new Response($code, ['Location' => $url], '');
    }
}
