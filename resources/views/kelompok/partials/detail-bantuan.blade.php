<div class="table-responsive">
    <table class="table table-bordered">
        <colgroup>
            <col style="width: 30%;">
            <col style="width: 70%;">
        </colgroup>
        <tr><td><strong>Sumber Dana:</strong></td><td>{{ $detail->sumber_dana }}</td></tr>
        <tr><td><strong>Nomor Proposal:</strong></td><td>{{ $detail->nomor_proposal }}</td></tr>
        <tr><td><strong>Tanggal Proposal:</strong></td><td>{{ $detail->tgl_proposal->format('d/m/Y') }}</td></tr>
        <tr><td><strong>NPHD:</strong></td><td>{{ $detail->nphd }}</td></tr>
        <tr><td><strong>Nomor NPHD:</strong></td><td>{{ $detail->nomor_nphd }}</td></tr>
        <tr><td><strong>Nomor BA Serah Terima:</strong></td><td>{{ $detail->nomor_ba_serah_terima }}</td></tr>
        <tr><td><strong>Tanggal BA Serah Terima:</strong></td><td>{{ optional($detail->tgl_ba_serah_terima)->format('d/m/Y') }}        </td></tr>
        <tr><td><strong>Jenis Ternak:</strong></td><td>{{ ucwords(str_replace('_', ' ', $detail->jenis_ternak)) }}</td></tr>
        
        @if($detail->jenis_ternak === 'unggas_petelur')
        <tr><td><strong>Populasi Awal:</strong></td><td>{{ $detail->populasi_awal_betina }} ekor</td></tr>
        @else
        <tr><td><strong>Populasi Awal Jantan:</strong></td><td>{{ $detail->populasi_awal_jantan }} ekor</td></tr>
        <tr><td><strong>Populasi Awal Betina:</strong></td><td>{{ $detail->populasi_awal_betina }} ekor</td></tr>
        <tr><td><strong>Total Populasi Awal:</strong></td><td>{{ $detail->total_populasi_awal }} ekor</td></tr>
        @endif
    </table>
</div>