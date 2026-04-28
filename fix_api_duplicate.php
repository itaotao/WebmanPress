<?php
$lines = file('admin/api.php');
$newLines = array_slice($lines, 0, 2639);
$newLines[] = "        default:\n";
$newLines[] = "            echo json_encode(['success' => false, 'message' => '未知操作']);\n";
$newLines[] = "            return;\n";
$newLines[] = "    }\n";
file_put_contents('admin/api.php', implode('', $newLines));
echo "Fixed!\n";
?>
