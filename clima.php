<?php

#If - Else

echo("<h3>Validacion If - Else<");

$edad =0;

if ($edad >=18)
{
    echo"su edad es: ".$edad.
    "y es mayor de edad";
}
else
{

    echo "Su edad es: ".$edad.
    "y es mayor de edad";

}
    
#Switch
echo("<h3>Seleccion Switch</h3>");

$dia =3;

switch($dia)
{
    case 1:echo "Lunes";
    break;
    case 2: echo "Martes";
    break;
    case 3:echo "Miercoles";
    break;
    case 4:echo "Jueves";
    break;
    case 5:echo "Viernes";
    break;
    case 6:echo "Sabado";
    break;
    case 7:echo "Domingo";
    break;
    default: eco"Dia invalido";
    break;
}

?>


