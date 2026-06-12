<?php $num = 0; ?>
<html>
    <head>
        <link rel="stylesheet" type="text/css" href="./src/styles.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    </head>
    <body>
    <?php
        //FETCH ALL IMAGES
        $img_names = [];
        foreach (glob("src/img/*.*") as $val => $file) {
            $img_names[$val] = $file;
            //echo $val.' - '.$file.' | ';
        }
        for ($cardNum=0; $cardNum < 1; $cardNum++) { 
            echo '<div class="container sheet">
                <div class="row bootstrap">
                    <h3 class="col-4">Loteria</h3>
                    <div class=" col-4">
                        <img src="./src/aguilar.jpeg" alt="Aguilar Logo" class="logo">
                    </div>
                    <h3 class="col-4" style="text-align: right;">Carta '.$cardNum.'</h3>
                </div>
                <div class="board">';
                        for ($row=0; $row < 4; $row++) { 
                            echo '<div class="row row-pictures">';
                            for ($col=0; $col < 4; $col++, $num++) {
                                echo '<div class="col pic container">
                                    <img src="'.$img_names[$num].'" alt="Loteria Picture" class="loteria-slot"
                                        style="width:140px;height:120px;">
                                    <div class="slot-num">'.$num.'</div>
                                    <div class="slot-desc">Iván</div>
                                </div>';
                            }
                            echo '</div>';
                        }
                echo '</div>
            </div>';
            }
        ?>
    </body>
</html>