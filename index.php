<?php
if (isset($_POST["submit"])) {
    $_SESSION['CRUST'] = $_POST['CRUST'];
    $_SESSION['SAUCE'] = $_POST['SAUCE'];
    $_SESSION['CHEESE'] = $_POST['CHEESE'];
    $_SESSION['PROTEIN'] = $_POST['PROTEIN'];
    $_SESSION['VEGGIE'] = $_POST['VEGGIE'];

    //Same Variable as
    Crust();
    Sauce();
    Cheese();
    Protein();
    Veggie();
    TOTAL();
}

function crust(): void
{
    switch ($_SESSION['CRUST']) {
        case 'Thin Crust':
            $_SESSION['crust-cost'] = '100';
            break;
        case 'Deep Dish':
            $_SESSION['crust-cost'] = '150';
            break;
        case 'Cauliflower':
            $_SESSION['crust-cost'] = '200';
            break;
        case 'Stuffed Crust':
            $_SESSION['crust-cost'] = '180';
            break;
        case 'Cheesy Garlic Crust':
            $_SESSION['crust-cost'] = '190';
            break;

        default:
            $_SESSION['crust-cost'] = 0;
            break;
    }
}
function sauce(): void
{
    switch ($_SESSION['SAUCE']) {
        case 'Clasic Tomato':
            $_SESSION['sauce-cost'] = '30';
            break;
        case 'White Garlic':
            $_SESSION['sauce-cost'] = '40';
            break;
        case 'BBQ':
            $_SESSION['sauce-cost'] = '45';
            break;
        case 'Spicy Buffalo':
            $_SESSION['sauce-cost'] = '45';
            break;
        case 'Basil Pesto':
            $_SESSION['sauce-cost'] = '55';
            break;
        default:
            $_SESSION['sauce-cost'] = 0;
            break;
    }
}
function CHEESE(): void
{
    switch ($_SESSION['CHEESE']) {
        case 'Mozzarella':
            $_SESSION['cheese-cost'] = '50';
            break;
        case 'Parmesan':
            $_SESSION['cheese-cost'] = '60';
            break;
        case 'Vegan Cheese':
            $_SESSION['cheese-cost'] = '80';
            break;
        case 'Extra Cheese':
            $_SESSION['cheese-cost'] = '50';
            break;
        case 'Sharp Chedder':
            $_SESSION['cheese-cost'] = '65';
            break;
        default:
            $_SESSION['cheese-cost'] = 0;
            break;
    }
}
function PROTEIN(): void
{
    switch ($_SESSION['PROTEIN']) {
        case 'Pepperoni':
            $_SESSION['protein-cost'] = '90';
            break;
        case 'Italian Sausage':
            $_SESSION['protein-cost'] = '100';
            break;
        case 'Grilled Chicken':
            $_SESSION['protein-cost'] = '110';
            break;
        case 'Ham':
            $_SESSION['protein-cost'] = '75';
            break;
        case 'Bacon Bits':
            $_SESSION['protein-cost'] = '110';
            break;
        default:
            $_SESSION['protein-cost'] = 0;
            break;
    }
}
function VEGGIE(): void
{
    switch ($_SESSION['VEGGIE']) {
        case 'Mushrooms':
            $_SESSION['veggie-cost'] = '40';
            break;
        case 'Bell Peppers':
            $_SESSION['veggie-cost'] = '35';
            break;
        case 'Olives':
            $_SESSION['veggie-cost'] = '45';
            break;
        case 'Spinach':
            $_SESSION['veggie-cost'] = '30';
            break;
        case 'Pineapple':
            $_SESSION['veggie-cost'] = '50';
            break;
        default:
            $_SESSION['veggie-cost'] = 0;
            break;
    }
}
//Total Function
function TOTAL()
{
    $_SESSION['TOTAL'] = $_SESSION['crust-cost'] + $_SESSION['sauce-cost'] + $_SESSION['cheese-cost'] + $_SESSION['protein-cost'] + $_SESSION['veggie-cost'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
</head>

<body>
    <center>
        <div style="background-color: red; margin:20px; padding: 10px;">

            <!-- My title -->
            <h1>PIZZA</h1>
            <br>

            <table border="1px" style="background-color: white;">
                <thead>
                    <th>Crust</th>
                    <th>Sauce</th>
                    <th>Cheese</th>
                    <th>Protein</th>
                    <th>Veggie</th>
                </thead>

                <tbody>
                    <form method="post">
                        <?php

                        $CRUST = array('Thin Crust', 'Deep Dish', 'Cauliflower', 'Stuffed Crust', 'Cheesy Garlic Crust');
                        $SAUCE = array('Clasic Tomato', 'White Garlic', 'BBQ', 'Spicy Buffalo', 'Basil Pesto');
                        $CHEESE = array('Mozzarella', 'Parmesan', 'Vegan Cheese', 'Extra Cheese', 'Sharp Chedder');
                        $PROTEIN = array('Pepperoni', 'Italian Sausage', 'Grilled Chicken', 'Ham', 'Bacon Bits');
                        $VEGGIE = array('Mushrooms', 'Bell Peppers', 'Olives', 'Spinach', 'Pineapple');


                        for ($i = 0; $i <= 4; $i++) {
                            echo '<tr>';

                            echo '<td><input type="radio" name="CRUST" id="crust-' . $CRUST[$i] . '" value="' . $CRUST[$i] . '"> <label for="crust-' . $CRUST[$i] . '">' . $CRUST[$i] . '</label></td>';
                            //crust

                            echo '<td><input type="radio" name="SAUCE" id="sauce-' . $SAUCE[$i] . '" value="' . $SAUCE[$i] . '"> <label for="sauce-' . $SAUCE[$i] . '">' . $SAUCE[$i] . '</label></td>';
                            //sauce

                            echo '<td><input type="radio" name="CHEESE" id="cheese-' . $CHEESE[$i] . '" value="' . $CHEESE[$i] . '"> <label for="cheese-' . $CHEESE[$i] . '">' . $CHEESE[$i] . '</label></td>';
                            //cheese

                            echo '<td><input type="radio" name="PROTEIN" id="protein-' . $PROTEIN[$i] . '" value="' . $PROTEIN[$i] . '"> <label for="protein-' . $PROTEIN[$i] . '">' . $PROTEIN[$i] . '</label></td>';
                            //protein

                            echo '<td><input type="radio" name="VEGGIE" id="veggie-' . $VEGGIE[$i] . '" value="' . $VEGGIE[$i] . '"> <label for="veggie-' . $VEGGIE[$i] . '">' . $VEGGIE[$i] . '</label></td>';
                            //veggie

                            echo '</tr>';
                        }
                        ?>

                </tbody>
            </table>
            <br>
            <!-- Submit  -->
            <input type="submit" name="submit">
            </form>

            <hr>

            <!-- Labels -->
            <label for="crust">CRUST:</label>
            <input type="text" id="crust" value="<?= $_SESSION['CRUST'] . ' - ₱ ' . $_SESSION['crust-cost'] ?>" disabled>
            <br>

            <label for="sauce">SAUCE:</label>
            <input type="text" id="sauce" value="<?= $_SESSION['SAUCE'] . ' - ₱ ' . $_SESSION['sauce-cost'] ?>" disabled>
            <br>

            <label for="cheese">CHEESE:</label>
            <input type="text" id="cheese" value="<?= $_SESSION['CHEESE'] . ' - ₱ ' . $_SESSION['cheese-cost'] ?>" disabled>
            <br>

            <label for="protein">PROTEIN:</label>
            <input type="text" id="protein" value="<?= $_SESSION['PROTEIN'] . ' - ₱ ' . $_SESSION['protein-cost'] ?>" disabled>
            <br>
            <label for="veggie">VEGGIE:</label>
            <input type="text" id="veggie" value="<?= $_SESSION['VEGGIE'] . ' - ₱ ' . $_SESSION['veggie-cost'] ?>" disabled>
            <br>


            <hr>

            <label for="total">TOTAL COST:</label>
            <input type="text" id="total" value="<?= '₱' . $_SESSION['TOTAL'] ?>" disabled>



            <style>
                 * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #55946e 0%, #1e1f1f 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            padding: 20px;
        }

        center > div {
            background: rgba(118, 202, 122, 0.25) !important;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(103, 187, 159, 0.3);
            border-radius: 12px;
            box-shadow: 0 8px 32px 0 rgba(119, 173, 194, 0.2), inset 0 1px 1px rgba(79, 172, 152, 0.1);
            max-width: 1000px;
            margin: 20px auto !important;
            padding: 40px !important;
        }

        h1 {
            color: #1a472f;
            font-weight: 300;
            letter-spacing: 2px;
            text-shadow: 0 2px 10px rgba(46, 117, 73, 0.5);
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            background: rgba(99, 173, 84, 0.08) !important;
            border: 1px solid rgba(59, 180, 59, 0.2) !important;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: inset 0 1px 0 rgba(49, 199, 87, 0.1);
            border-collapse: collapse;
        }

        thead th {
            background: linear-gradient(180deg, rgba(50, 165, 34, 0.3), rgba(96, 146, 100, 0.3));
            color:#FFB6C1;
            padding: 15px 12px;
            border-bottom: 1px solid rgba(28, 136, 37, 0.2);
            font-weight: 500;
            letter-spacing: 0.5px;
            text-align: left;
        }

        tbody td {
            padding: 12px;
            border: 1px solid rgba(99, 177, 75, 0.15) !important;
            background: rgba(71, 153, 84, 0.03);
            color: #54754e;
        }

        tbody tr:hover td {
            background: rgba(72, 136, 173, 0.1);
            transition: background 0.3s ease;
        }

        input[type="radio"] {
            accent-color: #54aa67;
            cursor: pointer;
            margin-right: 6px;
        }

        label {
            color: #dddddd;
            cursor: pointer;
            font-weight: 400;
        }

        input[type="text"] {
            background: rgba(99, 161, 97, 0.08) !important;
            border: 1px solid rgba(81, 173, 158, 0.3) !important;
            color: #8aa164;
            padding: 10px 12px;
            border-radius: 6px;
            font-weight: 500;
            box-shadow: inset 0 1px 3px rgba(78, 180, 121, 0.2);
            width: 100%;
            max-width: 400px;
            margin-left: 10px;
            font-size: 14px;
        }

        input[type="submit"] {
            background: linear-gradient(135deg, rgba(97, 161, 93, 0.6), rgba(84, 143, 170, 0.6));
            border: 1px solid rgba(88, 185, 181, 0.3);
            color: #71af71;
            padding: 12px 30px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(112, 153, 108, 0.3), inset 0 1px 0 rgba(102, 185, 106, 0.2);
            margin-top: 15px;
        }

        input[type="submit"]:hover {
            background: linear-gradient(135deg, rgba(105, 185, 94, 0.7), rgba(100, 153, 87, 0.7));
            box-shadow: 0 6px 20px rgba(81, 158, 132, 0.4), inset 0 1px 0 rgba(75, 139, 97, 0.3);
            transform: translateY(-2px);
        }

        input[type="submit"]:active {
            transform: translateY(0);
        }

        hr {
            border: none;
            border-top: 1px solid rgba(114, 151, 102, 0.2);
            margin: 25px 0;
        }

        .form-group {
            margin-top: 12px;
            display: flex;
            align-items: center;
        }

        .form-group label {
            display: inline-block;
            min-width: 140px;
            color: #64a076;
            font-weight: 500;
            margin-right: 10px;
        }

        .form-group input[type="text"] {
            margin-left: 0;
        }
            </style>
        </div>
    </center>
</body>

</html>