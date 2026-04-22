<?php
$n1 = $_POST['num1'];
$n2 = $_POST['num2'];
$op = $_POST['operation'];
class Calculadora {
    private $n1;
    private $n2;
    public function __construct($n1, $n2) {
        $this->n1 = $n1;
        $this->n2 = $n2;
    }
    public function calculate($op,){
        switch ($op) {
            case '+':
                return $this->n1 + $this->n2;
            case '-':
                return $this->n1 - $this->n2;
            case '*':
                return $this->n1 * $this->n2;
            case '/':
                if ($this->n2 != 0) {
                    return $this->n1 / $this->n2;
                }  
                    return  "Erro: Divisão por zero não pode ser concluída";
                    
        }
    }
}

$calc = new Calculadora($n1, $n2);
$result = $calc->calculate($op);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <p>O resultado da operação é: <?php echo $result; ?></p>
</body>
</html>