<?php
class Form
{
    private $fields = array();
    private $action;
    private $submit = "Submit Form";
    private $jumField = 0;

    public function __construct($action, $submit)
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function displayForm()
    {
        echo "<form action='" . $this->action . "' method='POST' class='form-modular'>";
        echo "<table width='100%' border='0' cellpadding='6'>";
        for ($j = 0; $j < count($this->fields); $j++) {
            $type = $this->fields[$j]['type'] ?? 'text';
            $val = htmlspecialchars($this->fields[$j]['value'] ?? '', ENT_QUOTES, 'UTF-8');
            echo "<tr><td align='right' width='25%'><label>" . $this->fields[$j]['label'] . "</label></td>";
            echo "<td>";
            if ($type === 'textarea') {
                echo "<textarea name='" . $this->fields[$j]['name'] . "' rows='5' required>" . $val . "</textarea>";
            } else {
                echo "<input type='" . $type . "' name='" . $this->fields[$j]['name'] . "' value='" . $val . "' required>";
            }
            echo "</td></tr>";
        }
        echo "<tr><td></td><td><button type='submit' class='btn btn-primary'>" . $this->submit . "</button></td></tr>";
        echo "</table>";
        echo "</form>";
    }

    public function addField($name, $label, $type = "text", $value = "")
    {
        $this->fields[$this->jumField]['name'] = $name;
        $this->fields[$this->jumField]['label'] = $label;
        $this->fields[$this->jumField]['type'] = $type;
        $this->fields[$this->jumField]['value'] = $value;
        $this->jumField++;
    }
}
?>
