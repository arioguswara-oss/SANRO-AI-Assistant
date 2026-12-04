<?php
// Formatting guard: retain every executable token and literal byte, including inline HTML.
$hashes=[];
foreach(array_slice($argv,1) as $path){
    $tokens=[];
    foreach(token_get_all(file_get_contents($path),TOKEN_PARSE) as $token){
        if(is_array($token)){
            if(in_array($token[0],[T_WHITESPACE,T_COMMENT,T_DOC_COMMENT],true))continue;
            $tokens[]=[$token[0],$token[1]];
        }else $tokens[]=$token;
    }
    $hashes[$path]=hash('sha256',serialize($tokens));
}
echo json_encode($hashes,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES)."\n";
