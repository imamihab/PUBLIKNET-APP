@extends('layouts.app')

@section('content')

<div class="row g-4">

    <!-- FORM -->

    <div class="col-md-4">

        <div class="content-card">

            <div class="content-card-header">

                Create Router NAS

            </div>

            <div class="content-card-body">

                <form
                    method="POST"
                    action="/settings/nas"
                >

                    @csrf

                    <div class="mb-3">

                        <label class="form-label">
                            Router Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            required
                        >

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Short Name
                        </label>

                        <input
                            type="text"
                            name="short_name"
                            class="form-control"
                            required
                        >

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            IP Address
                        </label>

                        <input
                            type="text"
                            name="ip_address"
                            class="form-control"
                            required
                        >

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Radius Secret
                        </label>

                        <input
                            type="text"
                            name="radius_secret"
                            class="form-control"
                            required
                        >

                    </div>

                    <button class="btn btn-primary w-100">

                        Submit

                    </button>

                </form>

            </div>

        </div>

    </div>

    <!-- TABLE -->

    <div class="col-md-8">

        <div class="content-card">

            <div class="content-card-header">

                Data Router NAS

            </div>

            <div class="content-card-body">

                <div class="table-responsive">

                    <table class="table align-middle">

                        <thead>

                            <tr>

                                <th>
                                    Router
                                </th>

                                <th>
                                    Short Name
                                </th>

                                <th>
                                    IP
                                </th>

                                <th>
                                    Secret
                                </th>

                                <th>
                                    Action
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @foreach($nas as $router)

                            <tr>

                                <td>

                                    {{ $router->name }}

                                </td>

                                <td>

                                    {{ $router->short_name }}

                                </td>

                                <td>

                                    {{ $router->ip_address }}

                                </td>

                                <td>

                                    {{ $router->radius_secret }}

                                </td>

                                <td>

                                    <form
                                        method="POST"
                                        action="/settings/nas/{{ $router->id }}"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            class="btn btn-sm btn-outline-danger"
                                        >

                                            Delete

                                        </button>

                                    </form>

                                </td>

                            </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection