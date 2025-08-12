<?php 
include('../config/koneksi.php');

include('../config/function.php');
include('proses/electre.php');

$qGetDataKriteria = mysqli_query($konek, "SELECT * FROM kriteria");



?>

<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.7.2/animate.min.css"> 

    <title>Proses Perhitungan Kombinasi Metode Electre dan SAW</title>
</head>
<body>

   <?php include('navbar.php'); ?> 
      
    <div class="container"> 
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb" style="background-color: unset;">
                <li class="breadcrumb-item active" aria-current="page">Proses Perhitungan Kombinasi Metode Electre dan SAW</li>
            </ol>
        </nav>        

        <div class="" id="home" aria-labelledby="home-tab">
            <?php 
              $electre = new electre;
              $electre->setKonek($konek);
              $electre->setJenis('kamera');
              $Allkriteria = $electre->getAllKriteria();
            ?>
            <div class="row">
              
              <div class="col-6 mt-3">
                  <h4>Nilai Bobot</h4>     
                  <p>Input nilai bobot tiap kriteria untuk perhitungan ELECTRE dan SAW</p>
                  <form action="hitung_electre.php" method="post">
                    <input type="hidden" value="kamera" name="jenis">
                    <?php  
                      foreach($Allkriteria as $kri ) {
                        // Debugging output
                        echo "<!-- Debug: id_kriteria = {$kri['id_kriteria']} -->";
                    ?>
                      <div class="form-group">
                        <label for="idK<?= $kri['id_kriteria'] ?>"><?= $kri['nama_kriteria'] ?> 
                            <input type="checkbox" class="check" data-id="<?= $kri['id_kriteria'] ?>">
                        </label>
                        <input type="hidden" name="id_kriteria[]" value="<?= $kri['id_kriteria'] ?>" id="k<?= $kri['id_kriteria'] ?>" disabled required>
                        
                        <!-- Select with different options for each id_kriteria -->
                        <select name="nilaiKriteria[]" id="idK<?= $kri['id_kriteria'] ?>" class="form-control" required disabled>
                            <option value="" disabled selected>Pilih Kriteria</option>
                            <?php
                                // Customize options based on $kri['id_kriteria']
                                $options = [];
                                switch ($kri['id_kriteria']) {
                                    case 8:
                                        $options = [
                                            ['value' => '1', 'text' => 'Sangat Buruk'],
                                            ['value' => '2', 'text' => 'Buruk'],
                                            ['value' => '3', 'text' => 'Cukup Baik'],
                                            ['value' => '4', 'text' => 'Baik'],
                                            ['value' => '5', 'text' => 'Sangat Baik']
                                        ];
                                        break;
                                    case 7:
                                        $options = [
                                            ['value' => '1', 'text' => '5 Orang'],
                                            ['value' => '2', 'text' => '4 Orang'],
                                            ['value' => '3', 'text' => '3 Orang'],
                                            ['value' => '4', 'text' => '2 Orang'],
                                            ['value' => '5', 'text' => '1 Orang']
                                        ];
                                        break;
                                    case 6:
                                        $options = [
                                            ['value' => '1', 'text' => 'Rp. 500.000 - Rp. 1.000.000'],
                                            ['value' => '2', 'text' => 'Rp. 1.000.000 - Rp. 1.500.000'],
                                            ['value' => '3', 'text' => 'Rp. 1.500.000 - Rp. 2.000.000'],
                                            ['value' => '4', 'text' => 'Rp. 2.000.000 - Rp. 2.500.000'],
                                            ['value' => '5', 'text' => 'Rp. 2.500.000 - Rp. 3.000.000']
                                        ];
                                        break;
                                    case 9:
                                        $options = [
                                            ['value' => '1', 'text' => 'Sangat Kurang'],
                                            ['value' => '2', 'text' => 'Kurang'],
                                            ['value' => '3', 'text' => 'Cukup Baik'],
                                            ['value' => '4', 'text' => 'Baik'],
                                            ['value' => '5', 'text' => 'Sangat Baik']
                                        ];
                                        break;
                                    default:
                                        $options = [
                                            ['value' => '1', 'text' => 'Option 1'],
                                            ['value' => '2', 'text' => 'Option 2'],
                                            ['value' => '3', 'text' => 'Option 3'],
                                            ['value' => '4', 'text' => 'Option 4'],
                                            ['value' => '5', 'text' => 'Option 5']
                                        ];
                                        break;
                                }

                                // Generate option tags
                                foreach ($options as $option) {
                                    echo "<option value=\"{$option['value']}\">{$option['text']}</option>";
                                }
                            ?>
                        </select>
                      </div>
                    <?php 
                      }
                    ?>

                      <div class="form-group">
                        <button class="btn btn-primary">Hitung</button>
                      </div>
                  </form>
              </div>
            </div>
        </div>                  
                        
    </div>    
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>
    <script type="text/javascript">
        $( document ).ready(function() {
            $('.check').change(function(){
                var id = $(this).attr('data-id');

                if ($(this).is(':checked')) 
                {          
                    $('#idK'+id).removeAttr('disabled');
                    $('#k'+id).removeAttr('disabled');
                } else {
                    $('#idK'+id).attr('disabled', true);
                    $('#k'+id).attr('disabled', true);
                }
            });
        });
    </script>

</body>
</html>
