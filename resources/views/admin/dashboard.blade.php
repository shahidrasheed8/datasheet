@php
    $pendingCount = $users->reject->isApproved()->filter->hasVerifiedEmail()->count();
@endphp
<x-app-layout>
    <x-slot name="header">
        <h1>{{ __('Administrator Dashboard') }}</h1>
    </x-slot>

    @if (session('status'))
        <div class="alert-banner success" role="status">{{ session('status') }}</div>
    @endif

    <div class="stats">
        <div class="stat">
            <div class="label">{{ __('Users') }}</div>
            <div class="val">{{ $users->count() }}</div>
        </div>
        <div @class(['stat', 'attention' => $pendingCount > 0])>
            <div class="label">{{ __('En attente de validation') }}</div>
            <div class="val">{{ $pendingCount }}</div>
        </div>
        <div class="stat">
            <div class="label">{{ __('Datasheets') }}</div>
            <div class="val">{{ array_sum($datasheetCountMap) }}</div>
        </div>
    </div>

    <section class="panel">
        <div class="panel-head"><h2>{{ __('Users') }}</h2></div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ __('User') }}</th>
                        <th>{{ __('Datasheets') }}</th>
                        <th>{{ __('Registered') }}</th>
                        <th>{{ __('Access') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>
                                <div class="identity">
                                    <div class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</div>
                                    <div>
                                        <strong>{{ $user->name }}</strong>
                                        <div class="email">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td data-label="{{ __('Datasheets') }}">{{ $datasheetCountMap[$user->id] ?? 0 }}</td>
                            <td data-label="{{ __('Registered') }}" class="nowrap">{{ $user->created_at?->isoFormat('ll') ?? 'N/A' }}</td>
                            <td data-label="{{ __('Access') }}">
                                @if ($user->isApproved())
                                    <span class="status-badge">{{ __('Approved') }}</span>
                                @elseif (! $user->hasVerifiedEmail())
                                    <span class="status-badge waiting">{{ __('E-mail non vérifié') }}</span>
                                @else
                                    <form method="POST" action="{{ route('admin.users.approve', $user) }}">
                                        @csrf
                                        <button type="submit" class="btn-amber btn-small">{{ __('Approve') }}</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel">
        <div class="panel-head"><h2>{{ __('Recent Activities') }}</h2></div>
        @if (count($recentActivities) > 0)
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>{{ __('User') }}</th>
                            <th>{{ __('Action') }}</th>
                            <th>{{ __('Details') }}</th>
                            <th>{{ __('Date') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentActivities as $activity)
                            <tr>
                                <td>
                                    <div class="identity">
                                        <div class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($activity['user_name'], 0, 1)) }}</div>
                                        <div>
                                            <strong>{{ $activity['user_name'] }}</strong>
                                            <div class="email">{{ $activity['user_email'] }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="{{ __('Action') }}">{{ $activity['action'] }}</td>
                                <td data-label="{{ __('Details') }}">{{ $activity['details'] }}</td>
                                <td data-label="{{ __('Date') }}" class="nowrap">{{ \Carbon\Carbon::parse($activity['date'])->isoFormat('lll') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="empty-state">{{ __('No recent activities found.') }}</p>
        @endif
    </section>
</x-app-layout>
