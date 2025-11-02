<?php
    function demo($name){
        echo "Goodmorning, $name! <br>";
    }

    demo("Alfiya");



        function age($age){
            echo "I am $age <br>";
        }

        age("18 year old");



        function sum($a,$b){
            $summ = $a+$b;
            echo "a+b is $summ <br> ";
        }
        sum(4,5);



        function dif($a,$b){
            $diff = $a-$b;
            echo "a-b is $diff <br>";
        }
        dif(5,4);


        
        function operator($a,$b){
            $add = $a+$b;
            $diff = $a-$b;
            $pdt = $a*$b;
            $div = $a/$b;
            echo " a+b = $add,a-b = $diff,a*b = $pdt,a/b = $div";
        }

        operator(5,4);
?>