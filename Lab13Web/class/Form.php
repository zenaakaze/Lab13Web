<?php
class Form
{
    private $action;
    private $method;
    private $fields = [];

    public function __construct($action = "", $method = "post")
    {
        $this->action = $action;
        $this->method = $method;
    }

    public function addField($name, $label, $type = "text", $value = "", $required = true)
    {
        $this->fields[] = [
            "kind" => "input", "name" => $name, "label" => $label,
            "type" => $type, "value" => $value, "required" => $required
        ];
    }

    public function addTextarea($name, $label, $value = "", $required = true)
    {
        $this->fields[] = [
            "kind" => "textarea", "name" => $name, "label" => $label,
            "value" => $value, "required" => $required
        ];
    }

    private function e($teks)
    {
        return htmlspecialchars((string) $teks, ENT_QUOTES, "UTF-8");
    }

    public function render($submitLabel = "Simpan")
    {
        $out = '<form method="' . $this->e($this->method) . '" action="' . $this->e($this->action) . '">';
        foreach ($this->fields as $f) {
            $name = $this->e($f["name"]);
            $req = $f["required"] ? " required" : "";
            $out .= '<p><label for="' . $name . '">' . $this->e($f["label"]) . '</label><br>';
            if ($f["kind"] === "textarea") {
                $out .= '<textarea id="' . $name . '" name="' . $name . '" rows="5" cols="50"' . $req . '>'
                    . $this->e($f["value"]) . '</textarea>';
            } else {
                $out .= '<input type="' . $this->e($f["type"]) . '" id="' . $name . '" name="' . $name
                    . '" value="' . $this->e($f["value"]) . '"' . $req . '>';
            }
            $out .= '</p>';
        }
        $out .= '<button type="submit">' . $this->e($submitLabel) . '</button></form>';
        echo $out;
    }
}
