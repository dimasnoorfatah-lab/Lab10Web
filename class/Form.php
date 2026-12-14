<?php
// Class Form sederhana untuk kompatibilitas pola Praktikum 10.
class Form
{
    public static function input(string $label,string $name,string $type='text',array $attrs=[]): string
    {
        $safe=htmlspecialchars($name,ENT_QUOTES,'UTF-8'); $a='';
        foreach($attrs as $k=>$v) $a.=' '.htmlspecialchars($k,ENT_QUOTES,'UTF-8').'="'.htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8').'"';
        return '<label for="'.$safe.'">'.htmlspecialchars($label,ENT_QUOTES,'UTF-8').'</label><input id="'.$safe.'" name="'.$safe.'" type="'.htmlspecialchars($type,ENT_QUOTES,'UTF-8').'"'.$a.'>';
    }
}
