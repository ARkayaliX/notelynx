<a @class([
    'd-table-row',
    'bg-body opacity-theme' => !$this->job['is_highlighted'],
    'fw-bold' => $this->job['is_bold'],
    'bg-primary opacity-theme-25' => $this->job['is_highlighted'],
]) wire:navigate href="{{ route('jobDetails', $this->job['hash_id']) }}">
    <label for="che-{{ $this->job['hash_id'] }}" class="d-table-cell p-2">
        @if ($this->job['user_id'] != Auth::id())
            <x-checkbox class="checkboxes" id="che-{{ $this->job['hash_id'] }}" value="{{ $this->job['hash_id'] }}" />
        @endif
    </label>
    <div class="d-table-cell p-2">
        <span class="badge bg-dark">{{ $this->job['code'] }}</span>
    </div>
    <div class="d-table-cell p-2">{{ $this->job['title'] }}</div>
    <div class="d-table-cell p-2">
        <span class="text-success">
            ${{ $this->job['ppt'] }}
        </span>
    </div>
    <div class="d-table-cell p-2">
        <div class="progress">
            <div @class([
                'progress-bar',
                'bg-primary' => $this->job['suc_rate'] >= 66,
                'bg-warning' => $this->job['suc_rate'] < 66 && $this->job['suc_rate'] > 33,
                'bg-danger' => $this->job['suc_rate'] >= 0 && $this->job['suc_rate'] < 34,
            ]) style="width: {{ $this->job['suc_rate'] }}%"></div>
        </div>
    </div>
    <div class="d-table-cell p-2">{{ $this->job['mtf'] }}</div>
    <div class="d-table-cell p-2">{{ $this->job['ttr'] }}</div>
    <div class="d-table-cell p-2">{{ $this->job['res_c'] . '/' . $this->job['rem'] }}</div>
    <div class="d-table-cell p-2" style="max-width: 5rem;">{{ $this->job['tasks_c'] . '/' . $this->job['workers'] }}
    </div>
    <div class="d-table-cell p-2" style="max-width: 5rem;">
        <object>
            <a wire:navigate href="{{ route('profile', Hashids::encode($this->job['user_id'])) }}">
                {{ $this->job['employer'] }}
            </a>
        </object>

        @if ($this->job['is_valid'])
            <span data-bs-toggle="tooltip" data-bs-title="Verified">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    class="bi bi-patch-check-fill" viewBox="0 0 16 16">
                    <path
                        d="M10.067.87a2.89 2.89 0 0 0-4.134 0l-.622.638-.89-.011a2.89 2.89 0 0 0-2.924 2.924l.01.89-.636.622a2.89 2.89 0 0 0 0 4.134l.637.622-.011.89a2.89 2.89 0 0 0 2.924 2.924l.89-.01.622.636a2.89 2.89 0 0 0 4.134 0l.622-.637.89.011a2.89 2.89 0 0 0 2.924-2.924l-.01-.89.636-.622a2.89 2.89 0 0 0 0-4.134l-.637-.622.011-.89a2.89 2.89 0 0 0-2.924-2.924l-.89.01-.622-.636zm.287 5.984-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7 8.793l2.646-2.647a.5.5 0 0 1 .708.708z" />
                </svg>
            </span>
        @endif
    </div>
</a>
