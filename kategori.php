<?php
include 'template/header.php';
?>
<!--begin::App Main-->
<main class="app-main">
  <!--begin::App Content Header-->
  <div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Row-->
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Jurusan</h3>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">sandi</li>
          </ol>
        </div>
      </div>
      <!--end::Row-->
    </div>
    <!--end::Container-->
  </div>
  <!--end::App Content Header-->
  <!--begin::App Content-->
  <div class="app-content">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Row-->
      <div class="row">
        <div class="col-12">
          <!-- Default box -->
          <div class="card mb-4">
            <div class="card-header">
              <h3 class="card-title">Sekolah</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th style="width: 10px">No</th>
                    <th>Jurusan</th>
                    <th>Peminat</th>
                    <th style="width: 40px">Jumlah</th>
                  </tr>
                </thead>
                <tbody>
                  <tr class="align-middle">
                    <td>1.</td>
                    <td>PPLG</td>
                    <td>
                      <div class="progress progress-xs">
                        <div
                          class="progress-bar progress-bar-danger"
                          style="width: 55%"></div>
                      </div>
                    </td>
                    <td><span class="badge text-bg-danger">55%</span></td>
                  </tr>
                  <tr class="align-middle">
                    <td>2.</td>
                    <td>TJKT</td>
                    <td>
                      <div class="progress progress-xs">
                        <div class="progress-bar text-bg-warning" style="width: 70%"></div>
                      </div>
                    </td>
                    <td><span class="badge text-bg-warning">70%</span></td>
                  </tr>
                  <tr class="align-middle">
                    <td>3.</td>
                    <td>AKULTANSI</td>
                    <td>
                      <div class="progress progress-xs progress-striped active">
                        <div class="progress-bar text-bg-primary" style="width: 30%"></div>
                      </div>
                    </td>
                    <td><span class="badge text-bg-primary">30%</span></td>
                  </tr>
                  <tr class="align-middle">
                    <td>4.</td>
                    <td>MPLB</td>
                    <td>
                      <div class="progress progress-xs progress-striped active">
                        <div class="progress-bar text-bg-success" style="width: 90%"></div>
                      </div>
                    </td>
                    <td><span class="badge text-bg-success">90%</span></td>
                  </tr>
                </tbody>
              </table>
            </div>
            <!-- /.card-body -->
            <div class="card-footer clearfix">
              <ul class="pagination pagination-sm m-0 float-end">
                <li class="page-item"><a class="page-link" href="#">&laquo;</a></li>
                <li class="page-item"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item"><a class="page-link" href="#">&raquo;</a></li>
              </ul>
            </div>
          </div>
          <!-- /.card -->
        </div>
      </div>
      <!--end::Row-->
    </div>
    <!--end::Container-->
  </div>
  <!--end::App Content-->
</main>
<?php
include "template/footer.php"
?>
<!--end::App Main-->
