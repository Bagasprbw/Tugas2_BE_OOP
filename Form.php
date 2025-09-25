<?php
class Form {
    private $form;

    public function __construct($action, $method) {
        $this->form = "<form action='$action' method='$method' class='p-3 border rounded bg-light'>";
    }

    public function text($name, $label) {
        $this->form .= "
        <div class='mb-3'>
            <label class='form-label'>$label</label>
            <input type='text' name='$name' class='form-control'>
        </div>";
    }

    public function password($name, $label) {
        $this->form .= "
        <div class='mb-3'>
            <label class='form-label'>$label</label>
            <input type='password' name='$name' class='form-control'>
        </div>";
    }

    public function textarea($name, $label) {
        $this->form .= "
        <div class='mb-3'>
            <label class='form-label'>$label</label>
            <textarea name='$name' class='form-control'></textarea>
        </div>";
    }

    public function radio($name, $label, $options = []) {
        $this->form .= "<div class='mb-3'><label class='form-label'>$label</label><br>";
        foreach($options as $value) {
            $this->form .= "
            <div class='form-check form-check-inline'>
                <input type='radio' class='form-check-input' name='$name' value='$value'>
                <label class='form-check-label'>$value</label>
            </div>";
        }
        $this->form .= "</div>";
    }

    public function checkbox($name, $label, $options = []) {
        $this->form .= "<div class='mb-3'><label class='form-label'>$label</label><br>";
        foreach($options as $value) {
            $this->form .= "
            <div class='form-check form-check-inline'>
                <input type='checkbox' class='form-check-input' name='{$name}[]' value='$value'>
                <label class='form-check-label'>$value</label>
            </div>";
        }
        $this->form .= "</div>";
    }

    public function select($name, $label, $options = []) {
        $this->form .= "
        <div class='mb-3'>
            <label class='form-label'>$label</label>
            <select name='$name' class='form-select'>";
        foreach($options as $value) {
            $this->form .= "<option value='$value'>$value</option>";
        }
        $this->form .= "</select></div>";
    }

    public function submit($value) {
        $this->form .= "<button type='submit' class='btn btn-primary'>$value</button>";
    }

    public function display() {
        $this->form .= "</form>";
        echo $this->form;
    }
}
?>
