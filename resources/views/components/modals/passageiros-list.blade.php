@if($passageiros->isEmpty())
    <div class="alert alert-warning text-center">Nenhum passageiro encontrado.</div>
@else
    <table class="table table-sm table-striped align-middle">
        <thead class="table-light">
        <tr>
            <th class="text-sm-start">Nome</th>
            <th>CPF</th>
            <th>Data Nascimento</th>
        </tr>
        </thead>
        <tbody>
        @foreach($passageiros as $passageiro)
            <tr>
                <td class="text-sm-start">{{ $passageiro->cgs->z01_v_nome ?? '—' }}</td>
                <td>{{ $passageiro->cgs->z01_c_cpf ?? '—' }}</td>
                <td>{{ \Carbon\Carbon::parse($passageiro->cgs->z01_d_nasc)->format('d/m/Y') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endif
