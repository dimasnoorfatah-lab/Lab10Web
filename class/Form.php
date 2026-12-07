<?php
<<<<<<< HEAD
// Class Form sederhana untuk kompatibilitas pola Praktikum 10.
class Form
{
    public static function input(string $label,string $name,string $type='text',array $attrs=[]): string
    {
        $safe=htmlspecialchars($name,ENT_QUOTES,'UTF-8'); $a='';
        foreach($attrs as $k=>$v) $a.=' '.htmlspecialchars($k,ENT_QUOTES,'UTF-8').'="'.htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8').'"';
        return '<label for="'.$safe.'">'.htmlspecialchars($label,ENT_QUOTES,'UTF-8').'</label><input id="'.$safe.'" name="'.$safe.'" type="'.htmlspecialchars($type,ENT_QUOTES,'UTF-8').'"'.$a.'>';
=======
class Form
{
    private $fields = [];
    private $action;
    private $submit;
    private $values = [];
    private $errors = [];
    private $cancelUrl = "";
    private $cancelLabel = "Batal";

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    /**
     * $attrs: ["required" => true, "value" => "default", "placeholder" => "..."]
     */
    public function addField($name, $label, $type = "text", $options = [], $attrs = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "email", "number"];
        if (!in_array($type, $allowed, true)) $type = "text";
        $this->fields[] = [
            "name" => $name, "label" => $label,
            "type" => $type, "options" => $options, "attrs" => $attrs
        ];
    }

    // Isi nilai field (mis. dari $_POST atau data database)
    public function setValues(array $values)
    {
        $this->values = $values;
    }

    // Pesan error per field: ["judul" => "Judul wajib diisi"]
    public function setErrors(array $errors)
    {
        $this->errors = $errors;
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    private function value($field)
    {
        if (array_key_exists($field["name"], $this->values)) {
            return $this->values[$field["name"]];
        }
        return $field["attrs"]["value"] ?? "";
    }

    // Tombol batal opsional (tautan kembali)
    public function setCancel($url, $label = "Batal")
    {
        $this->cancelUrl = $url;
        $this->cancelLabel = $label;
    }

    public function displayForm()
    {
        echo '<form class="form" action="' . $this->e($this->action) . '" method="POST">';
        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $id   = "f_" . preg_replace('/[^a-zA-Z0-9_]/', "_", $field["name"]);
            $val  = $this->value($field);
            $req  = !empty($field["attrs"]["required"]) ? " required" : "";
            $ph   = isset($field["attrs"]["placeholder"])
                  ? ' placeholder="' . $this->e($field["attrs"]["placeholder"]) . '"' : "";
            $grup = in_array($field["type"], ["radio", "checkbox"], true);
            $adaError = isset($this->errors[$field["name"]]);

            echo '<div class="form-row' . ($adaError ? ' has-error' : '') . '">';
            $tanda = $req ? ' <span class="req" aria-hidden="true">*</span>' : '';
            if ($grup) {
                echo '<span class="form-label">' . $this->e($field["label"]) . $tanda . '</span>';
            } else {
                echo '<label class="form-label" for="' . $id . '">' . $this->e($field["label"]) . $tanda . '</label>';
            }
            echo '<div class="form-control">';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea id="' . $id . '" name="' . $name . '" rows="5"' . $req . $ph . '>'
                        . $this->e($val) . '</textarea>';
                    break;
                case "select":
                    echo '<select id="' . $id . '" name="' . $name . '"' . $req . '>';
                    foreach ($field["options"] as $v => $label) {
                        $sel = ((string)$val === (string)$v) ? " selected" : "";
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>'
                            . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;
                case "radio":
                    echo '<div class="choices">';
                    foreach ($field["options"] as $v => $label) {
                        $chk = ((string)$val === (string)$v) ? " checked" : "";
                        echo '<label><input type="radio" name="' . $name
                            . '" value="' . $this->e($v) . '"' . $chk . $req . '> '
                            . $this->e($label) . '</label>';
                    }
                    echo '</div>';
                    break;
                case "checkbox":
                    $checked = is_array($val) ? array_map('strval', $val) : [];
                    echo '<div class="choices">';
                    foreach ($field["options"] as $v => $label) {
                        $chk = in_array((string)$v, $checked, true) ? " checked" : "";
                        echo '<label><input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($v) . '"' . $chk . '> '
                            . $this->e($label) . '</label>';
                    }
                    echo '</div>';
                    break;
                case "password":
                    // password tidak pernah diisi ulang
                    echo '<input type="password" id="' . $id . '" name="' . $name . '"' . $req . '>';
                    break;
                case "date":
                case "email":
                case "number":
                    echo '<input type="' . $field["type"] . '" id="' . $id . '" name="' . $name . '" value="'
                        . $this->e($val) . '"' . $req . $ph . '>';
                    break;
                default:
                    echo '<input type="text" id="' . $id . '" name="' . $name . '" value="'
                        . $this->e($val) . '"' . $req . $ph . '>';
            }

            if ($adaError) {
                echo '<div class="field-error">' . $this->e($this->errors[$field["name"]]) . '</div>';
            }
            echo '</div></div>';
        }
        echo '<div class="form-actions"><button type="submit" class="btn">' . $this->e($this->submit) . '</button>';
        if ($this->cancelUrl !== "") {
            echo '<a class="btn btn-ghost" href="' . $this->e($this->cancelUrl) . '">' . $this->e($this->cancelLabel) . '</a>';
        }
        echo '</div></form>';
>>>>>>> c3654fcfd50d5088f8752c47305084b40e1d08e6
    }
}
