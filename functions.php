<?php
    function validate($fields){
        foreach($fields as $field){
            if(!isset($_POST[$field])){
                die("$field is not set");
            }

            if(trim($_POST[$field]) === ''){
                die("$field can not be empty");
            }
        }
    }
?>