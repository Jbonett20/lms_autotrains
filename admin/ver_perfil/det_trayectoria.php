<!-- Products table -->
<div style="overflow: auto;">
    <table id="TableData"
        class="display table table-striped table-bordered table-condensed table-primary table-vertical-center js-table-sortable">
        <thead>
            <tr>
                <th style="width: 1%;" class="center">#</th>
                <th style="width: 1%;" class="center">C&Oacute;DIGO</th>
                <th class="center">NOMBRE DEL CURSO</th>
                <th style="width: 1%;" class="center">TIPO</th>
                <th class="center">NIVEL</th>
                <th class="center">FECHA</th>
                <th class="center">RESULTADO</th>
                <th class="center">ESTADO</th>
                <!-- <th class="center" style="width: 100px;">CERTIFICADO</th> -->
            </tr>
        </thead>
        <tbody>
            <?php
            $var_CantNotas = 0;
            $var_SumNotas = 0;
            $var_PromNotas = 0;

            foreach ($registros_tray as $key => $Data_Traysel) {
                $var_CantNotas++;
                $var_SumNotas = $var_SumNotas + $Data_Traysel['score'];
            ?>
                <tr class="selectable">
                    <td class="center" style="width: 5%;"><?php echo $key + 1; ?></td>
                    <td class="center" style="width: 5%;"><?php echo $Data_Traysel['newcode']; ?></td>
                    <td class="center" style="width: 30%;"><strong><?php echo $Data_Traysel['course']; ?></strong></td>
                    <td class="center"style="width: 10%;"><?php echo $Data_Traysel['type']; ?></td>
                    <td class="center" style="width: 10%;">
                        <?php if ($Data_Traysel['level_id'] == "4") { ?>
                            <span title="Común">
                                <img src="../assets/images/distinciones/comun.png" style="width: 20px;" alt="Bronce">
                            </span>
                            <!-- <br><span
                                class="text-warning" style="font-size: 10px;">Común</span> -->
                        <?php } elseif ($Data_Traysel['level_id'] == "3") { ?>
                            <span title="Junior">
                                <img src="../assets/images/distinciones/junior.png" style="width: 20px;" alt="Bronce">
                            </span>
                            <!-- <br><span
                                class="text-warning" style="font-size: 10px;">Junior</span> -->
                        <?php } elseif ($Data_Traysel['level_id'] == "2") { ?>
                            <span title="Senior">
                                <img src="../assets/images/distinciones/senior.png" style="width: 20px;" alt="Plata">
                            </span>
                            <!-- <br><span
                                class="text-default" style="font-size: 10px;">Senior</span> -->
                        <?php } elseif ($Data_Traysel['level_id'] == "1") { ?>
                            <span title="Master">
                                <img src="../assets/images/distinciones/master.png" style="width: 20px;" alt="Oro">
                            </span>
                            <!-- <br><span
                                class="text-primary" style="font-size: 10px;">Master</span> -->
                        <?php } ?>
                    </td>
                    <td class="center" style="width: 15%;"><?php echo ($Data_Traysel['date_creation']); //$Data_Traysel['date_creation']; 
                                            ?></td>
                    <td style="width: 10%;" class="center">
                        <?php echo $Data_Traysel['score']; ?>
                    </td>
                    <td class="center">
                        <?php
                        switch ($Data_Traysel['status']) {
                            case 'GANADO':
                                echo '<span style="background-color:rgb(38, 130, 10);" class="badge badge-success">GANADO</span>';
                                break;
                            case 'POR VER':
                                echo '<span style="background-color:rgb(129, 128, 128);" class="badge badge-success">POR VER</span>';
                                break;
                            case 'PERDIDO':
                                echo '<span style="background-color:rgb(138, 11, 6);" class="badge badge-success">PERDIDO</span>';
                                break;
                            case 'HOMOLOGADO':
                                echo '<span style="background-color:rgb(40, 62, 186);" class="badge badge-success">HOMOLOGADO</span>';
                                break;
                        }
                        ?>
                    </td>
                    <!-- <td class="center">
                        <?php if ($Data_Traysel['score'] >= 75) { ?>
                            <a href="certificado.php?course_id=<?php echo $Data_Traysel['course_id']; ?>&date=<?php echo $Data_Traysel['date_creation']; ?>&user_id=<?php echo $_GET['id']; ?>"
                                target="_blank" class="btn btn-sm" style="background-color: #5E5F5F;"><i
                                    class="fa fa-certificate"></i></a>
                        <?php } ?>
                    </td> -->
                </tr>
            <?php }
            if ($var_SumNotas > 0) {
                $var_PromNotas = round($var_SumNotas / $var_CantNotas, 0);
            }
            ?>
            <input type="hidden" value="<?php echo ($var_PromNotas); ?>" name="PromedioNotas<?php echo ($idCharge_Tray); ?>"
                id="PromedioNotas<?php echo ($idCharge_Tray); ?>">
        </tbody>
    </table>
</div>
<!-- // Products table END -->