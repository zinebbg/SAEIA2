<?php session_start(); ?>
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAE'IA 2024</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" integrity="sha512-jnSuA4Ss2PkkikSOLtYs8BlYIeeIK1h99ty4YfvRPAlzr377vr3CXDb7sb7eEEBYjDtcYj+AjBH3FLv5uSJuXg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.8/umd/popper.min.js" integrity="sha512-TPh2Oxlg1zp+kz3nFA0C5vVC6leG/6mm1z9+mA81MI5eaUVqasPLO8Cuk4gMF4gUfP5etR73rgU/8PNMsSesoQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="{{ asset('css/accueil.css') }}">
</head>
<body>
<!-- Header -->
@include('partials.header')

<div class="img-background">
    <!-- Hero Content -->
    <div class="hero-content">
        <h1>La liste des Sponsors</h1>
    </div>
</div>



<div class="container mt-5">
    <div class="d-flex justify-content-between">
        <h1>Sponsors List</h1>
        <a href="{{ route('sponsors.export') }}" class="btn btn-success">Export to Excel</a>
        <a href="{{ route('logout') }}" class="btn btn-danger align-self-center"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>


    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-hover table-bordered align-middle text-center">
        <thead class="table-dark">
        <tr>
            <th scope="col">Nom</th>
            <th scope="col">Prénom</th>
            <th scope="col">Entreprise</th>
            <th scope="col">Titre Emploi</th>
            <th scope="col">Email</th>
            <th scope="col">Numéro de Téléphone</th>
            <th scope="col">Type de Sponsoring</th>
            <th scope="col">Reçu de Virement</th>
            <th scope="col">Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($sponsors as $sponsor)
            <tr>
                <td>{{ $sponsor->nom }}</td>
                <td>{{ $sponsor->prenom }}</td>
                <td>{{ $sponsor->entreprise }}</td>
                <td>{{ $sponsor->titre_emploi }}</td>
                <td>{{ $sponsor->email }}</td>
                <td>{{ $sponsor->numero_tel }}</td>
                <td>{{ $sponsor->type_sponsoring }}</td>
                <td>
                    <!-- Button to trigger modal or open PDF -->
                    @if (in_array(pathinfo($sponsor->photo_de_virement, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'gif']))
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modal{{ $sponsor->id }}">
                            View Photo
                        </button>
                        <!-- Modal for Image -->
                        <div class="modal fade" id="modal{{ $sponsor->id }}" tabindex="-1" aria-labelledby="modalLabel{{ $sponsor->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalLabel{{ $sponsor->id }}">Reçu de Virement</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body text-center">
                                        <img src="{{ asset('storage/' . $sponsor->photo_de_virement) }}" alt="Virement Photo" class="img-fluid">
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif (pathinfo($sponsor->photo_de_virement, PATHINFO_EXTENSION) == 'pdf')
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#pdfModal{{ $sponsor->id }}">
                            View PDF
                        </button>
                        <!-- Modal for PDF -->
                        <div class="modal fade" id="pdfModal{{ $sponsor->id }}" tabindex="-1" aria-labelledby="pdfModalLabel{{ $sponsor->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="pdfModalLabel{{ $sponsor->id }}">Reçu de Virement</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <iframe src="{{ asset('storage/' . $sponsor->photo_de_virement) }}" width="100%" height="500px"></iframe>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <span class="text-muted">No preview available</span>
                    @endif
                </td>

                <td>
                    <a href="{{ route('sponsors.edit', $sponsor->id) }}" class="btn btn-sm btn-secondary"><i class="fas fa-edit"></i> Edit</a>
                    <form action="{{ route('sponsors.destroy', $sponsor->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this Sponsor?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="fas fa-trash-alt"></i> Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>


    {{ $sponsors->links() }} <!-- Pagination links -->
</div>


<!-- footer -->
@include('partials.footer')
<!-- end of footer-->

<script src="{{ asset('js/script.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js" integrity="sha512-ykZ1QQr0Jy/4ZkvKuqWn4iF3lqPZyij9iRv6sGqLRdTPkY69YX6+7wvVGmsdBbiIfN/8OdsI7HABjvEok6ZopQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

</body>
</html>

