@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h4>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <div class="card text-white bg-primary">
                                <div class="card-body">
                                    <h5 class="card-title">Total Users</h5>
                                    <p class="card-text display-4">1,024</p>
                                </div>
                            </div>
                        </div>
                        <!-- Tambahan card lainnya -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection