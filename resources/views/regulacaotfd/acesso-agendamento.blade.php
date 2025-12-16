@extends('layouts.pwa')

@section('content')
    <div class="headerpage container align-items-center justify-content-center">
        <div class="row p-2">
            <hr class="col w-50 d-inline-block justify-content-center mt-3">
            <span class="col text-center"><h3>Consultar Pedidos</h3></span>
            <hr class="col w-50 d-inline-block mt-3">
        </div>
    </div>
    <div class="container-fluid ">
        <div class="row justify-content-center mt-2 ">
            <div class="container-center mt-5 w-50">
                <form action="{{ route('consulta.pedidotfd') }}" method="POST" id="cpfForm">
                    @csrf
                    <div class="mb-3">
                        <label for="cpf" class="form-label">CPF: </label>
                        <input type="text" class="form-control" id="cpf" onChange="validaCPFCNPJ()" name="cpf" placeholder="000.000.000-00" required>
                        <div class="invalid-feedback">
                            CPF inválido.
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="data_nascimento" class="form-label">Data de Nascimento: </label>
                        <input type="date" class="form-control" id="data_nascimento" name="data_nascimento" required>
                    </div>
                    <button type="submit" class="btn btn-success">Consultar</button>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('public/js/valida-cpfcnpj.js') }}"></script>
        <script type="text/javascript">
            const validaCPFCNPJ = function () {
                const input = document.getElementById('cpf');
                const cpf = input.value;

                if (validarCPF(cpf)) {
                    input.classList.remove('is-invalid');
                    input.classList.add('is-valid');
                } else {
                    input.classList.remove('is-valid');
                    input.classList.add('is-invalid');
                }
                return null;
            }
            document.getElementById('cpf').addEventListener('change', validaCPFCNPJ());

            flatpickr("#data_inicio", {
                dateFormat: "d/m/Y"
            });
            flatpickr("#data_fim", {
                dateFormat: "d/m/Y"
            });
        </script>
    @endpush
@endsection
