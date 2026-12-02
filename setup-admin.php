<?php
// CLI ONLY. Run: php setup-admin.php username password
if(PHP_SAPI!=='cli'){http_response_code(403);exit('CLI only');}
require __DIR__.'/app/bootstrap.php';
$user=$argv[1]??'';$pass=$argv[2]??'';
if(!preg_match('/^[a-zA-Z0-9_]{4,80}$/',$user)||strlen($pass)<8||!preg_match('/[a-zA-Z]/',$pass)||!preg_match('/[0-9]/',$pass)){exit("Username min 4 chars, password min 8 chars with letters and numbers.\n");}
q('INSERT INTO users(username,password_hash,role) VALUES(?,?,?)',[$user,password_hash($pass,PASSWORD_DEFAULT),'Administrator']);echo "Administrator created. Delete setup-admin.php after setup.\n";
