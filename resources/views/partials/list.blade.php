@php
    $data       = $data ?? [];
    $canCreate  = $canCreate ?? false;
    $canEdit    = $canEdit ?? false;
    $detail     = $detail ?? false;
    $first      = count($data) ? (array) $data[0] : [];

    if (empty($columns)) {
        $columns = [];
        foreach (array_keys($first) as $k) {
            $columns[] = ['key' => $k, 'label' => $k, 'type' => 'text'];
        }
    }

    $idKey = null;
    foreach (array_keys($first) as $k) {
        if (preg_match('/^id/i', $k)) { $idKey = $k; break; }
    }
    if (!$idKey) {
        foreach (['No.', 'Kode Pengguna'] as $k) {
            if (array_key_exists($k, $first)) { $idKey = $k; break; }
        }
    }
    $showAction = $idKey && ($canEdit || $detail);
@endphp

<div class="page-head">
    <h1 class="page-title">{{ $title }}</h1>
    @if ($canCreate && !empty($createLabel))
        <a href="{{ route($routeBase . '.create') }}" class="btn">{{ $createLabel }}</a>
    @endif
</div>

<div class="card">
    <div class="table-scroll">
        <table class="data">
            <thead>
                <tr>
                    @foreach ($columns as $c)
                        <th class="{{ ($c['type'] ?? '') === 'money' ? 'right' : '' }}">{{ $c['label'] }}</th>
                    @endforeach
                    @if ($showAction)
                        <th class="center">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $row)
                    <tr>
                        @foreach ($columns as $c)
                            @php $v = $row->{$c['key']} ?? ''; $t = $c['type'] ?? 'text'; @endphp
                            @if ($t === 'mask')
                                <td>••••••••</td>
                            @elseif ($t === 'money')
                                <td class="right">{{ is_numeric($v) ? 'Rp ' . number_format($v, 0, ',', '.') : $v }}</td>
                            @else
                                <td>{{ $v }}</td>
                            @endif
                        @endforeach

                        @if ($showAction)
                            @php $rid = $row->{$idKey}; @endphp
                            <td class="center">
                                <span class="act">
                                    @if ($detail)
                                        <a href="{{ route($routeBase . '.show', $rid) }}">Detail</a>
                                    @endif
                                    @if ($canEdit)
                                        <a href="{{ route($routeBase . '.edit', $rid) }}">Edit</a>
                                        <form method="POST" action="{{ route($routeBase . '.destroy', $rid) }}" onsubmit="return confirm('Hapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit">Hapus</button>
                                        </form>
                                    @endif
                                </span>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td class="empty" colspan="{{ count($columns) + ($showAction ? 1 : 0) }}">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
