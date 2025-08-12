   <nav class="navbar navbar-expand-lg navbar-dark" style="background: #1aab18" >
        <div class="container">
          <a class="navbar-brand" href="index.php">
            <img src="../images/logodompet.png" width="33" height="33" class="d-inline-block align-top" alt="">
          </a>
          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarNavDropdown">
            <ul class="navbar-nav">
              <li class="nav-item <?php echo (getURL($_SERVER['REQUEST_URI']) == 'index' )? 'active': '';  ?> ">
                <a class="nav-link" href="<?= base_url(); ?>index.php">Dashboard </a>
              </li>

              <li class="nav-item <?php echo (getURL($_SERVER['REQUEST_URI']) == 'kriteria' )? 'active': '';  ?> ">
                <a class="nav-link" href="<?= base_url(); ?>kriteria.php">Kriteria</a>
              </li>

              <li class="nav-item <?php echo (getURL($_SERVER['REQUEST_URI']) == 'alternatif' )? 'active': '';  ?> ">
                <a class="nav-link" href="<?= base_url(true,'','', 'admin/'); ?>alternatif.php">Alternatif </a>
              </li>

              <li class="nav-item <?php echo (getURL($_SERVER['REQUEST_URI']) == 'proses' )? 'active': '';  ?> ">
                <a class="nav-link" href="<?= base_url(); ?>elecsaw.php">Proses Perhitungan</a>
              </li>
              
              <li class="nav-item <?php echo (getURL($_SERVER['REQUEST_URI']) == 'logout' )? 'active': '';  ?> ">
                <a class="nav-link" href="<?= base_url(); ?>logout.php">Logout </a>
              </li>
            </ul>
          </div>
        </div>
      </nav>