<?php
  include 'pg_sessao.php';
// Gera token único para cada formulário
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

  <?php 
    include 'pg_titulo.php'; 
  ?>
  
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
   <!-- DataTables -->
  <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  <!-- daterange picker -->
  <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css">
  <!-- iCheck for checkboxes and radio inputs -->
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Bootstrap Color Picker -->
  <link rel="stylesheet" href="plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- Select2 -->
  <link rel="stylesheet" href="plugins/select2/css/select2.min.css">
  <link rel="stylesheet" href="plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
  <!-- Bootstrap4 Duallistbox -->
  <link rel="stylesheet" href="plugins/bootstrap4-duallistbox/bootstrap-duallistbox.min.css">
  <!-- BS Stepper -->
  <link rel="stylesheet" href="plugins/bs-stepper/css/bs-stepper.min.css">
  <!-- dropzonejs -->
  <link rel="stylesheet" href="plugins/dropzone/min/dropzone.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css"> 
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<!-- Site wrapper -->
<div class="wrapper">
  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="" role="button"><i class="fas fa-bars"></i></a>
      </li>
    </ul>
    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <!-- Navbar Search -->
      <li class="nav-item">
        <a class="nav-link" href="sair.php" title="Sair" role="button">
          <i class="fas fa-sign-out-alt"></i>
        </a>
      </li>
      <!-- Messages Dropdown Menu -->
      <!-- Notifications Dropdown Menu -->
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <?php 
      include 'pg_logo_empresa.php'; 
    ?>
    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user (optional) -->
      <?php 
        include 'pg_sessao_usuario.php'; 
      ?>
      <!-- SidebarSearch Form -->
      <!-- Sidebar Menu -->
      <?php 
        include 'pg_menu.php'; 
      ?>
      <!-- /.sidebar-menu -->

    </div>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <!--<div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Nova Funcionalidade</h1>
          </div>
          <div class="col-sm-6">
          </div>
        </div>
      </div>-->
    </section><!-- /.container-fluid -->

    <!-- Main content -->
    <section class="content">

      <!-- Default box -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title"> Ponto Digital</h3>
          <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
              <i class="fas fa-minus"></i>
            </button>
          </div>
        </div>
        <div class="card-body">
          <div class="col-md-12">
            <div class="card card-primary">
              <!-- form start -->
              <form action="cad_ponto_aprendiz.php" method="POST">
                <div class="card-body">
                  <div class="form-group">
                    <label for="exampleInputEmail1">ID</label>
                    <input name="id_aluno" type="text" class="form-control" value="<?php echo $_SESSION['id_aluno'];?>" readonly>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputEmail1">Aprendiz</label>
                    <input name="nome" type="text" class="form-control" value="<?php echo $_SESSION['nome'];?>" readonly>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputEmail1">Empresa</label>
                    <input name="nome_empresa" type="text" class="form-control" value="<?php echo $_SESSION['nome_empresa'];?>" readonly>
                    <input name="id_empresa" type="hidden" class="form-control" value="<?php echo $_SESSION['id_empresa'];?>" readonly>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputEmail1">Instituição de Ensino</label>
                    <input name="nome_instituicao" type="text" class="form-control" value="<?php echo $_SESSION['nome_instituicao'];?>" readonly>
                    <input name="id_instituicao_educacao" type="hidden" class="form-control" value="<?php echo $_SESSION['id_instituicao_educacao'];?>" readonly>
                  </div>

                  <div class="form-group">
                    <label for="idLocalizacao">Localização</label>
                    <div class="input-group">
                      <input name="localizacao" type="text" class="form-control" id="idLocalizacao"  placeholder="Ex: -23.5505, -46.6333"  readonly>
                      <div class="input-group-append">
                        <button   class="btn btn-primary" type="button"   id="btnPegarLocalizacao"   >
                          <i class="fas fa-map-marker-alt"></i> Pegar Localização
                        </button>
                      </div>
                    </div>
                      <small class="form-text text-muted" id="resultado"></small>
                      <div id="meu-mapa" style="display: none; height: 300px; width: 100%; margin-top: 15px; border-radius: 5px; border: 1px solid #ccc; z-index: 1;"></div>
                  </div>
                  <div class="card-footer">
                    <button type="submit"  class="btn btn-success" id="btnCadastrar"style="display: none;" >Cadastrar</button>
                  </div>
                </div>
              </form>
              <!-- form end -->
            </div>
          </div>
        </div>

        
        <!-- /.card-body -->
        <div class="card-footer">
          
        </div>
        <!-- /.card-footer-->
      </div>
      <!-- /.card -->

      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Visualizar Dados</h3>
          <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
              <i class="fas fa-minus"></i>
            </button>
          </div>
        </div>
        <div class="card-body">
          <div class="col-md-12">
            <div class="card card-primary">
              <!-- form start -->
                <div class="card-body">
                  <table id="example1" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>ID</th>
                        <th>Aprendiz</th>
                        <th>Empresa</th>
                        <th>Instituição de Ensino</th>
                        <th>Data-Hora</th>
                        <th>Status</th>
                        <th>Localização</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php 
                        include 'ler_ponto.php';
                      ?>
                    </tbody>
                    <tfoot>
                      <tr>
                        <th>ID</th>
                        <th>Aprendiz</th>
                        <th>Empresa</th>
                        <th>Instituição de Ensino</th>
                        <th>Data-Hora</th>
                        <th>Status</th>
                        <th>Localização</th>
                      </tr>
                    </tfoot>
                  </table>
                </div>
              <!-- form end -->
            </div>
          </div>
        </div>

        
        <!-- /.card-body -->
        <div class="card-footer">
        </div>
        <!-- /.card-footer-->
      </div>
      <!-- /.card -->

    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <footer class="main-footer">
    <?php 
      include 'pg_footer.php'; 
    ?>
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
  //habilitar botão cadastrar após o mapa carregar
 document.getElementById('btnPegarLocalizacao').addEventListener('click', function () {

    // Simulação da captura da localização
    document.getElementById('idLocalizacao').value = "-23.5505, -46.6333";

    // Exibe o botão cadastrar
    document.getElementById('btnCadastrar').style.display = 'inline-block';
});


  // Pegando os elementos do HTML
  const resultado = document.getElementById("resultado");
  const divMapa = document.getElementById("meu-mapa");
  const inputLocalizacao = document.getElementById("idLocalizacao"); // Para salvar o dado
  const btnBotao = document.getElementById("btnPegarLocalizacao");

  let mapa; // Variável para guardar o mapa
  let marcador; // Variável para guardar o pino

  // Faz o botão acionar a sua função quando clicado
  btnBotao.addEventListener("click", obterLocalizacao);

  function obterLocalizacao() {
      if ("geolocation" in navigator) {
          resultado.innerText = "Buscando sua localização...";
          resultado.className = "form-text text-info"; // Cor azul do Bootstrap
          navigator.geolocation.getCurrentPosition(sucesso, erro);
      } else {
          resultado.innerText = "Geolocalização não suportada pelo seu navegador.";
          resultado.className = "form-text text-danger";
      }
  }

  function sucesso(posicao) {
      const latitude = posicao.coords.latitude;
      const longitude = posicao.coords.longitude;
      
      // PREENCHE O INPUT DO FORMULÁRIO COM AS COORDENADAS
      inputLocalizacao.value = `${latitude}, ${longitude}`;

      resultado.innerText = "Localização encontrada!";
      resultado.className = "form-text text-success"; // Cor verde
      divMapa.style.display = "block"; // Mostra a div do mapa

      // Se o mapa já existir (o usuário clicou duas vezes), nós apenas movemos a visão
      if (mapa) {
          mapa.setView([latitude, longitude], 15);
          // Atualiza a posição do marcador (o pino) para o novo local
          marcador.setLatLng([latitude, longitude]);
          return; 
      }

      // 1. Inicializa o mapa e define o centro (lat, lng) e o zoom (15)
      mapa = L.map('meu-mapa').setView([latitude, longitude], 15);

      // 2. Adiciona os "ladrilhos" (as imagens do mapa) do OpenStreetMap
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          attribution: '© OpenStreetMap contributors'
      }).addTo(mapa);

      // 3. Adiciona um marcador na sua exata posição e guarda na variável
      marcador = L.marker([latitude, longitude]).addTo(mapa)
          .bindPopup('Você está aqui!')
          .openPopup();

      // Um pequeno ajuste (hack) necessário para o Leaflet desenhar o mapa 
      // corretamente quando ele sai do display:none para o display:block
      setTimeout(() => { mapa.invalidateSize(); }, 100);
  }

  function erro(erro) {
      resultado.innerText = "Não foi possível obter a localização. Erro: " + erro.message;
      resultado.className = "form-text text-danger"; // Cor vermelha
  }
</script>

<script src="https://maps.googleapis.com/maps/api/js?key=SUA_CHAVE_DE_API_AQUI&callback=iniciarApp" async defer></script>
</script>

<script src="plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- DataTables  & Plugins -->
<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="plugins/jszip/jszip.min.js"></script>
<script src="plugins/pdfmake/pdfmake.min.js"></script>
<script src="plugins/pdfmake/vfs_fonts.js"></script>
<script src="plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<!-- Select2 -->
<script src="plugins/select2/js/select2.full.min.js"></script>
<!-- Bootstrap4 Duallistbox -->
<script src="plugins/bootstrap4-duallistbox/jquery.bootstrap-duallistbox.min.js"></script>
<!-- InputMask -->
<script src="plugins/moment/moment.min.js"></script>
<script src="plugins/inputmask/jquery.inputmask.min.js"></script>
<!-- date-range-picker -->
<script src="plugins/daterangepicker/daterangepicker.js"></script>
<!-- bootstrap color picker -->
<script src="plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Bootstrap Switch -->
<script src="plugins/bootstrap-switch/js/bootstrap-switch.min.js"></script>
<!-- BS-Stepper -->
<script src="plugins/bs-stepper/js/bs-stepper.min.js"></script>
<!-- dropzonejs -->
<script src="plugins/dropzone/min/dropzone.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="dist/js/demo.js"></script>
<!-- Page specific script -->
<script>
  $(function () {
    //Initialize Select2 Elements
    $('.select2').select2()

    //Initialize Select2 Elements
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    })

    

    //Date and time picker
    $('#reservationdatetime').datetimepicker({ icons: { time: 'far fa-clock' } });

    //Date range picker
    $('#reservation').daterangepicker()
    //Date range picker with time picker
    $('#reservationtime').daterangepicker({
      timePicker: true,
      timePickerIncrement: 30,
      locale: {
        format: 'MM/DD/YYYY hh:mm A'
      }
    })
    //Date range as a button
    $('#daterange-btn').daterangepicker(
      {
        ranges   : {
          'Today'       : [moment(), moment()],
          'Yesterday'   : [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
          'Last 7 Days' : [moment().subtract(6, 'days'), moment()],
          'Last 30 Days': [moment().subtract(29, 'days'), moment()],
          'This Month'  : [moment().startOf('month'), moment().endOf('month')],
          'Last Month'  : [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        },
        startDate: moment().subtract(29, 'days'),
        endDate  : moment()
      },
      function (start, end) {
        $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'))
      }
    )

    //Timepicker
    $('#timepicker').datetimepicker({
      format: 'LT'
    })

    //Bootstrap Duallistbox
    $('.duallistbox').bootstrapDualListbox()

    //Colorpicker
    $('.my-colorpicker1').colorpicker()
    //color picker with addon
    $('.my-colorpicker2').colorpicker()

    $('.my-colorpicker2').on('colorpickerChange', function(event) {
      $('.my-colorpicker2 .fa-square').css('color', event.color.toString());
    })

    $("input[data-bootstrap-switch]").each(function(){
      $(this).bootstrapSwitch('state', $(this).prop('checked'));
    })

  })

  $(document).ready(function () {

    function parseNumber(value) {
        if (!value) {
            return 0;
        }

        value = value.toString()
                     .replace(",", ".")
                     .replace(/[^0-9.-]+/g, "");

        let numero = parseFloat(value);

        return isNaN(numero) ? 0 : numero;
    }
    // Função para atualizar o valor total
    function atualizarValorTotal() {
        let hospedagem = parseNumber($("#idHospedagem").val());
        let passagem   = parseNumber($("#idPassagem").val());
        let translado  = parseNumber($("#idTranslado").val());
        let inscricao  = parseNumber($("#idInscricao").val());
        let diaria     = parseNumber($("#idDiaria").val());

        let total = hospedagem + passagem + translado + inscricao + diaria;

        $("#idValorTotal").val(total.toFixed(2));
    }
    $("#idHospedagem").on("input", atualizarValorTotal);
    $("#idPassagem").on("input", atualizarValorTotal);
    $("#idTranslado").on("input", atualizarValorTotal);
    $("#idInscricao").on("input", atualizarValorTotal);
    $("#idDiaria").on("input", atualizarValorTotal);
    atualizarValorTotal();

    $("#example1").DataTable({
        responsive: true,
        lengthChange: false,
        autoWidth: false,
        buttons: ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');

});

  // BS-Stepper Init
  document.addEventListener('DOMContentLoaded', function () {
    window.stepper = new Stepper(document.querySelector('.bs-stepper'))
  })

  // DropzoneJS Demo Code Start
  Dropzone.autoDiscover = false

  // Get the template HTML and remove it from the doumenthe template HTML and remove it from the doument
  var previewNode = document.querySelector("#template")
  previewNode.id = ""
  var previewTemplate = previewNode.parentNode.innerHTML
  previewNode.parentNode.removeChild(previewNode)

  var myDropzone = new Dropzone(document.body, { // Make the whole body a dropzone
    url: "/target-url", // Set the url
    thumbnailWidth: 80,
    thumbnailHeight: 80,
    parallelUploads: 20,
    previewTemplate: previewTemplate,
    autoQueue: false, // Make sure the files aren't queued until manually added
    previewsContainer: "#previews", // Define the container to display the previews
    clickable: ".fileinput-button" // Define the element that should be used as click trigger to select files.
  })

  myDropzone.on("addedfile", function(file) {
    // Hookup the start button
    file.previewElement.querySelector(".start").onclick = function() { myDropzone.enqueueFile(file) }
  })

  // Update the total progress bar
  myDropzone.on("totaluploadprogress", function(progress) {
    document.querySelector("#total-progress .progress-bar").style.width = progress + "%"
  })

  myDropzone.on("sending", function(file) {
    // Show the total progress bar when upload starts
    document.querySelector("#total-progress").style.opacity = "1"
    // And disable the start button
    file.previewElement.querySelector(".start").setAttribute("disabled", "disabled")
  })

  // Hide the total progress bar when nothing's uploading anymore
  myDropzone.on("queuecomplete", function(progress) {
    document.querySelector("#total-progress").style.opacity = "0"
  })

  // Setup the buttons for all transfers
  // The "add files" button doesn't need to be setup because the config
  // `clickable` has already been specified.
  document.querySelector("#actions .start").onclick = function() {
    myDropzone.enqueueFiles(myDropzone.getFilesWithStatus(Dropzone.ADDED))
  }
  document.querySelector("#actions .cancel").onclick = function() {
    myDropzone.removeAllFiles(true)
  }
  // DropzoneJS Demo Code End
</script>

<script>
  $(function () {
    $("#example1").DataTable({
      retrieve: true,
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>
</body>
</html>
