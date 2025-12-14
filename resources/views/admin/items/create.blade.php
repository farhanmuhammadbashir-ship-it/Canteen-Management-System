@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h2>{{ __('Create New Menu Item') }}</h2>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('admin.items.store') }}" enctype="multipart/form-data">
                        @csrf

                        @include('admin.items.form', ['item' => null])

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">
                                {{ __('Save Item') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection