<?php
$tipo = $_SESSION['tipo'];
if($tipo==2){
echo"
      <nav class='mt-2'>
        <ul class='nav nav-pills nav-sidebar flex-column' data-widget='treeview' role='menu' data-accordion='false'>
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class='nav-item'>
            <a href='#' class='nav-link'>
              <i class='nav-icon fas fas fa-cog'></i>
              <p>
                Configuração
                <i class='right fas fa-angle-left'></i>
              </p>
            </a>
            <ul class='nav nav-treeview'>
              <li class='nav-item'>
                <a href='gerenciar_empresa_logada.php' class='nav-link'>
                  <i class='far fa-circle nav-icon'></i>
                  <p>Empresa</p>
                </a>
              </li>
              <li class='nav-item'>
                <a href='gerenciar_instituicao_educacao_empresa.php' class='nav-link'>
                  <i class='far fa-circle nav-icon'></i>
                  <p>Instituição de Educação</p>
                </a>
              </li>
              <li class='nav-item'>
                <a href='gerenciar_aprendiz_empresa.php' class='nav-link'>
                  <i class='far fa-circle nav-icon'></i>
                  <p>Aprendiz</p>
                </a>
              </li>
              <li class='nav-item'>
                <a href='ponto_aprendiz_empresa.php' class='nav-link'>
                  <i class='far fa-circle nav-icon'></i>
                  <p>Visualizar Ponto</p>
                </a>
              </li>
            </ul>
          </li>

          
        </ul>
      </nav>

";
}else if($tipo==1){
echo"
      <nav class='mt-2'>
        <ul class='nav nav-pills nav-sidebar flex-column' data-widget='treeview' role='menu' data-accordion='false'>
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class='nav-item'>
            <a href='#' class='nav-link'>
              <i class='nav-icon fas fas fa-cog'></i>
              <p>
                Configuração
                <i class='right fas fa-angle-left'></i>
              </p>
            </a>
            <ul class='nav nav-treeview'>
              <li class='nav-item'>
                <a href='visualizar_batidas.php' class='nav-link'>
                  <i class='far fa-circle nav-icon'></i>
                  <p>Visualizar Batidas</p>
                </a>
              </li>
            </ul>
          </li>

          
        </ul>
      </nav>

";
}
else if($tipo==3){
echo"
      <nav class='mt-2'>
        <ul class='nav nav-pills nav-sidebar flex-column' data-widget='treeview' role='menu' data-accordion='false'>
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class='nav-item'>
            <a href='#' class='nav-link'>
              <i class='nav-icon fas fas fa-cog'></i>
              <p>
                Configuração
                <i class='right fas fa-angle-left'></i>
              </p>
            </a>
            <ul class='nav nav-treeview'>
              <li class='nav-item'>
                <a href='gerenciar_usuario.php' class='nav-link'>
                  <i class='far fa-circle nav-icon'></i>
                  <p>Usuário</p>
                </a>
              </li>
              <li class='nav-item'>
                <a href='gerenciar_empresa.php' class='nav-link'>
                  <i class='far fa-circle nav-icon'></i>
                  <p>Empresa</p>
                </a>
              </li>
              <li class='nav-item'>
                <a href='gerenciar_instituicao_educacao.php' class='nav-link'>
                  <i class='far fa-circle nav-icon'></i>
                  <p>Instituição de Educação</p>
                </a>
              </li>
              <li class='nav-item'>
                <a href='gerenciar_aprendiz.php' class='nav-link'>
                  <i class='far fa-circle nav-icon'></i>
                  <p>Aprendiz</p>
                </a>
              </li>
            </ul>
          </li>

          
        </ul>
      </nav>

";
}


?>