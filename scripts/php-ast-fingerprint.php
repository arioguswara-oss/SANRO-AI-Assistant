<?php
/** Audit-only AST guard. Not shipped in the plugin; requires a process-local ext-ast. */
if (!extension_loaded('ast')) throw new RuntimeException('Audit ext-ast required');
function pure_literal98($value): bool {
    if (!$value instanceof ast\Node) return is_scalar($value)||$value===null;
    if ($value->kind===ast\AST_CONST) {
        $name=$value->children['name']??null;
        return $name instanceof ast\Node&&in_array(strtolower($name->children['name']??''),['true','false','null'],true);
    }
    if ($value->kind===ast\AST_ARRAY) {
        foreach($value->children as $item)if(!$item instanceof ast\Node||$item->kind!==ast\AST_ARRAY_ELEM||$item->flags!==0||!pure_literal98($item->children['value'])||!pure_literal98($item->children['key']))return false;
        return true;
    }
    return false; // No variables, function calls, arbitrary constants, autoloads or references.
}
function normalized_ast98($value) {
    if (!$value instanceof ast\Node) return $value;
    $flags=$value->flags;
    if ($value->kind===ast\AST_ARRAY&&in_array($flags,[ast\flags\ARRAY_SYNTAX_LONG,ast\flags\ARRAY_SYNTAX_SHORT],true))$flags=ast\flags\ARRAY_SYNTAX_LONG;
    if(in_array($value->kind,[ast\AST_METHOD,ast\AST_CLASS_CONST_GROUP,ast\AST_PROP_GROUP],true)&&!($flags&(ast\flags\MODIFIER_PUBLIC|ast\flags\MODIFIER_PRIVATE|ast\flags\MODIFIER_PROTECTED)))$flags|=ast\flags\MODIFIER_PUBLIC;
    $children=[];
    foreach($value->children as $name=>$child){
        if(in_array($name,['docComment','__declId'],true))continue;
        $children[$name]=normalized_ast98($child);
    }
    if($value->kind===ast\AST_BINARY_OP&&in_array($flags,[ast\flags\BINARY_IS_EQUAL,ast\flags\BINARY_IS_NOT_EQUAL,ast\flags\BINARY_IS_IDENTICAL,ast\flags\BINARY_IS_NOT_IDENTICAL],true)){
        $left=$value->children['left'];$right=$value->children['right'];
        if(pure_literal98($left)||pure_literal98($right)){
            $pair=[$children['left'],$children['right']];usort($pair,static fn($a,$b)=>strcmp(serialize($a),serialize($b)));$children=['left'=>$pair[0],'right'=>$pair[1]];
        }
    }
    return ['kind'=>$value->kind,'flags'=>$flags,'children'=>$children];
}
function fingerprint98(string $code): string {return hash('sha256',serialize(normalized_ast98(ast\parse_code($code,120))));}
if(($argv[1]??'')==='--self-test'){
    $pairs=[
        ['<?php final class A{function f(){return [1,2];}}','<?php final class A{public function f(){return array(1,2,);}}',true],
        ['<?php if($x===true){send();}','<?php if(true===$x){send();}',true],
        ['<?php if($x===[]){send();}','<?php if(array()===$x){send();}',true],
        ['<?php if($x===autoloadable::KEY){send();}','<?php if(autoloadable::KEY===$x){send();}',false],
        ['<?php if($enabled===false){send();}','<?php if($enabled===true){send();}',false],
        ['<?php $sql="UPDATE fixed WHERE count<3";','<?php $sql="UPDATE fixed WHERE count<4";',false],
        ['<?php echo "<button hidden>Help</button>";','<?php echo "<button>Help</button>";',false],
        ['<?php class A{public function f(){}}','<?php class A{private function f(){}}',false],
        ['<?php if(first()===second()){send();}','<?php if(second()===first()){send();}',false],
        ['<?php $x=$i++;','<?php $x=++$i;',false],
    ];
    foreach($pairs as $i=>[$a,$b,$equal]){if((fingerprint98($a)===fingerprint98($b))!==$equal)throw new RuntimeException('AST guard self-test failed');echo 'PASS AST positive/negative boundary '.($i+1)."\n";}
    exit;
}
$hashes=[];foreach(array_slice($argv,1) as $path)$hashes[$path]=fingerprint98(file_get_contents($path));echo json_encode($hashes,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES)."\n";
