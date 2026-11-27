<?php
require dirname(__DIR__).'/auth.php';
function encodeRecord($r){return json_encode($r);}
function decodeRecord($r){return json_decode($r,true);}
if (!preg_match('~^/links(?:/([0-9]+))?$~D',$path,$matches)) reply([],404);
$id = isset($matches[1]) ? (int)$matches[1] : null;
$db->exec('CREATE TABLE IF NOT EXISTS links(id INTEGER PRIMARY KEY, owner TEXT, body TEXT)');
$stmt=$db->prepare('SELECT id,body FROM links WHERE owner=? AND (? IS NULL OR id=?) ORDER BY id DESC');
$stmt->execute([$owner,$id,$id]);
$rows=[];
foreach ($stmt as $row) {
    $item = ['id'=>$row['id']] + decodeRecord($row['body']);
    if ($id || stripos(implode(' ',$item),$_GET['q'] ?? '')!==false) $rows[]=$item;
}
if ($id!==null && !$rows) reply([],404);
if ($method==='GET') reply($id===null ? $rows : $rows[0]);
if ($method==='DELETE' && $id) {
    $db->prepare('DELETE FROM links WHERE id=? AND owner=?')->execute([$id,$owner]);
    reply([]);
}
if (!(($method==='PUT' && $id) || ($method==='POST' && !$id))) reply([],405);
$data=[];
foreach (explode(' ','title url category') as $key) {
    if (!isset($input[$key]) || !is_scalar($input[$key]) || trim((string)$input[$key])==='') reply(['missing'=>$key],422);
    $data[$key]=trim((string)$input[$key]);
}
if (!filter_var($data['url'],FILTER_VALIDATE_URL) || !in_array(parse_url($data['url'],PHP_URL_SCHEME),['http','https'])) reply([],422);
if ($id) {
    $db->prepare('UPDATE links SET body=? WHERE id=? AND owner=?')->execute([encodeRecord($data),$id,$owner]);
    reply(['id'=>$id]);
}
$db->prepare('INSERT INTO links(owner,body) VALUES(?,?)')->execute([$owner,encodeRecord($data)]);
reply(['id'=>(int)$db->lastInsertId()],201);
