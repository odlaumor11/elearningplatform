@extends('admin.admin_master')

@section('admin')

				<!-- Content Body -->
				<div class="u-body">
					<!-- Doughnut Chart -->
					<div class="row">

					    <!-- Card -->
                        <div class="card col-lg-12 mb-5">
                            <!-- Card Header -->
                            <header class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                                <h2 class="h4 card-header-title">Student Accounts</h2>
                                <button class="btn btn-primary" style="display: flex; align-items: center;" data-toggle="modal" data-target=".bd-example-modal-lg">
                                    <i class="fas fa-plus" style="margin-right: 5px;"></i> Create Teacher
                                </button>
                            </header>


                            <!-- End Card Header -->

                            <!-- Crad Body -->
                            <div class="card-body pt-0">
                                <!-- Table -->
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Lastame</th>
                                            <th>Firstname</th>
                                            <th>MI</th>
                                            <th>Email</th>
                                            <th>Date Created</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                        </thead>

                                        <tbody>
                                        <!-- <tr>
                                            <td class="font-weight-semi-bold">1</td>
                                            <td class="font-weight-semi-bold">Admin</td>
                                            <td class="font-weight-semi-bold">Admin</td>
                                            <td class="font-weight-semi-bold">A.</td>
                                            <td class="font-weight-semi-bold">admin@gmail.com</td>
                                            <td class="font-weight-semi-bold">05-05-2025</td>
                                            <td class="text-center">
                                                <div class="dropdown">
                                                    <a id="basicTable1MenuInvoker" class="u-icon-sm link-muted" href="#" role="button" aria-haspopup="true" aria-expanded="false"
                                                        data-toggle="dropdown"
                                                        data-offset="8">
                                                        <span class="ti-more"></span>
                                                    </a>
                                                    <div class="dropdown-menu dropdown-menu-right" style="width: 150px;">
                                                        <div class="card border-0 p-3">
                                                            <ul class="list-unstyled mb-0">
                                                                <li class="mb-3">
                                                                    <a class="d-block link-dark" href="#">View</a>
                                                                </li>
                                                                <li>
                                                                    <a class="d-block link-dark" href="#">Edit</a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr> -->

                                        </tbody>
                                    </table>
                                </div>
                                <!-- End Table -->
                            </div>
                            <!-- Crad Body -->
                        </div>
					    <!-- End Card -->

                                        
					</div>
				</div>
				<!-- End Content Body -->

		</main>
		<!-- End Main -->
@endsection