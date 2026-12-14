<?php

namespace CusForm\FormItem\CheckBoxText;

use Illuminate\Support\Str;
use Qscmf\Builder\FormType\FormType;
use Think\View;

class CheckBoxText implements FormType
{

    function build(array $form_type)
    {
        $view = new View();

        if ($form_type['value']){
            $decoded_value = json_decode(htmlspecialchars_decode($form_type['value']), true);
            $form_type['value'] = is_array($decoded_value) ? $decoded_value : [];
        }
        $view->assign('form', $form_type);
        $view->assign('gid',md5(Str::uuid()));
        $content = $view->fetch(__DIR__ . '/checkbox_text.html');
        return $content;
    }
}