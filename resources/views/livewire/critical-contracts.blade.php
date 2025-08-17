<div class="card-body">
    <div class="list-group list-group-flush my-n3">
        @foreach($contracts->take(5) as $contract)
            <div class="list-group-item">
                <div class="row align-items-center">
                    <div class="col">
                        <strong><a href="{{ route('contract.show', $contract) }}">{{ $contract->title }}</a></strong>
                        <div class="my-0 text-muted small">{{ $contract->company->name }}</div>
                    </div>
                    <div class="col-auto">
                        <strong>{{ now()->diffInDays(\Carbon\Carbon::parse($contract->end_date)) }} days left</strong>
                        <div class="progress mt-2" style="height: 4px;">
                            <div class="progress-bar" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div> <!-- / .list-group -->
</div> <!-- / .card-body -->
