<section class="content">

      <!-- Default box -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title"> Gerenciar Usuário</h3>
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
              <form action="cad_usuario.php" method="POST">
                <div class="card-body">
                  <div class="form-group">
                    <label for="exampleInputEmail1">Nome</label>
                    <input name="nome_usuario" type="text" class="form-control" id="exampleInputEmail1" placeholder="Digite o nome">
                  </div>
                  <div class="form-group">
                    <label for="exampleInputEmail1">E-mail</label>
                    <input name="email" type="email" class="form-control" id="exampleInputEmail1" placeholder="Digite o e-mail">
                  </div>
                  <div class="form-group">
                    <input name="senha" value="123456" type="hidden" class="form-control" id="exampleInputEmail1" placeholder="Digite a senha">
                  </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  <button type="submit" class="btn btn-success">Cadastrar</button>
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
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Ação</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php 
                        include 'ler_usuario.php';
                      ?>
                    </tbody>
                    <tfoot>
                      <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Ação</th> 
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
          Footer
        </div>
        <!-- /.card-footer-->
      </div>
      <!-- /.card -->

    </section>