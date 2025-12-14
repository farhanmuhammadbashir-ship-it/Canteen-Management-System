@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h2>{{ __('Edit Menu Item: ') . $item->name }}</h2>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('admin.items.update', $item) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        @include('admin.items.form', ['item' => $item])

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">
                                {{ __('Update Item') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection