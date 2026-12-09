<div>
    <div class="mb-3 d-grid d-md-block">
        <a class="btn" href="{{ route('feeds') }}">
            <span>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    class="bi bi-arrow-90deg-left" viewBox="0 0 16 16">
                    <path fill-rule="evenodd"
                        d="M1.146 4.854a.5.5 0 0 1 0-.708l4-4a.5.5 0 1 1 .708.708L2.707 4H12.5A2.5 2.5 0 0 1 15 6.5v8a.5.5 0 0 1-1 0v-8A1.5 1.5 0 0 0 12.5 5H2.707l3.147 3.146a.5.5 0 1 1-.708.708z" />
                </svg>
            </span>

            {{ __('Back') }}
        </a>
    </div>

    <div class="col-md-4 mx-auto mb-4">
        <div class="card border-0 shadow-sm">
            <svg width="100%" height="200" class="card-img-top border-2 border-bottom" alt="...">
                <image href="{{ asset('storage/'. $article->photo) ?? 'https://storage.googleapis.com/proudcity/mebanenc/uploads/2021/03/placeholder-image.png' }}" width="100%" height="100%"></image>
            </svg>


            <h3 class="card-body text-center">
                {{ $article->title }}
            </h3>
        </div>
    </div>

    <div class="d-md-flex d-grid mb-3 justify-content-center gap-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <strong>{{ __('Author:') }}</strong>

                <a class="text-decoration-none" href="{{ route('profile', $article->author->nickname) }}">
                    <img class="rounded-circle" src="{{ $article->author->profile_photo_url }}" width="50"
                        height="50" alt="{{ $article->author->name }}'s photo">

                    <span>
                        {{ $article->author->name }}
                    </span>
                </a>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body align-content-center">
                <strong>{{ __('Created At:') }}</strong>
                <span>{{ $article->created_at . ' (' . $article->created_at->diffForHumans() . ')' }}</span>
            </div>
        </div>
    </div>

    <div class="mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <p>{!! $article->content !!}</p>
            </div>
        </div>
    </div>

    <div class="col-md-5 mx-auto mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-md-flex d-grid gap-3 justify-content-md-around">
                    @if ($article->author->id != Auth::id())
                        <x-button data-bs-toggle="modal" data-bs-target="#modal-id-supportModal">
                            {{ __('Support') }}
                        </x-button>

                        
                    <x-modal wire:model="supportModal" id="supportModal">
                        <div class="modal-header fw-bold">Support Author</div>

                        <form wire:submit="sendSupport">
                            <div class="modal-body">

                                @if (Session::has('suc_support'))
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                        {{ Session::get('suc_support') }}
                                    </div>
                                @endif

                                <div class="mb-3">
                                    <label class="fw-bold" for="amount">{{ __('Amount') }}</label>
                                    <x-input @class(['is-invalid' => $errors->has('amount')]) wire:model="amount" id="amount"
                                        type="number" min="0" step="0.01" value="0" />
                                    <x-input-error for="amount" />
                                </div>

                                <div>
                                    <h6 class="fw-bold">Support Status:</h6>

                                    <div class="form-check">
                                        <label class="form-check-label">
                                            <input wire:model="is_visible" type="radio" name="su-status"
                                                @class([
                                                    'is-invalid' => $errors->has('is_visible'),
                                                    'form-check-input',
                                                ]) value="1" />
                                            {{ __('Show my name') }}
                                        </label>
                                    </div>

                                    <div class="form-check">
                                        <label class="form-check-label">
                                            <input wire:model="is_visible" type="radio" name="su-status"
                                                @class([
                                                    'is-invalid' => $errors->has('is_visible'),
                                                    'form-check-input',
                                                ]) value="0" />
                                            {{ __('Show as Anonymous') }}
                                        </label>
                                    </div>

                                    <x-input-error for="is_visible" />
                                </div>
                            </div>
                            <div class="modal-footer">
                                <x-secondary-button data-bs-dismiss="modal">
                                    {{ __('Cancel') }}
                                </x-secondary-button>

                                <x-button>
                                    {{ __('Send') }}
                                </x-button>
                            </div>
                        </form>
                    </x-modal>
                    @endif

                    <li class="list-unstyled" data-bs-toggle="tooltip" data-bs-title="Click to show the supporters">
                        <div data-bs-toggle="modal" data-bs-target="#modal-id-supporters-list"
                            class="fs-5 bg-light rounded-3 p-2 text-success text-center shadow-sm" role="button">
                            ${{ number_format($article->votes()->sum('support_amount'), 2) }}
                        </div>
                    </li>

                    <x-modal wire:model="supportersList" id="supporters-list">
                        <div class="modal-header">
                            {{ __('Supporters List') }}
                        </div>

                        <div class="modal-body">
                            @forelse ($supporters as $row)
                                <div
                                    class="d-md-flex d-grid justify-content-between bg-light p-3 rounded shadow-sm align-items-center">
                                    <div class="">
                                        @if ($row->is_visible)
                                            <a class="text-decoration-none"
                                                href="{{ route('profile', $row->user->nickname) }}">
                                                <img class="rounded-circle" src="{{ $row->user->profile_photo_url }}"
                                                    width="50" height="50" alt="">
                                                {{ $row->user->name }}
                                            </a>
                                        @else
                                            {{ __('Anonymous') }}
                                        @endif
                                    </div>

                                    <div>
                                        <span class="text-success fs-5">${{ $row->support_amount }}</span>
                                    </div>
                                </div>
                            @empty
                            <div class="text-center text-muted">
                                {{ __('No supporters found.') }}
                            </div>
                            @endforelse
                        </div>

                        <div class="modal-footer">
                            <x-secondary-button data-bs-dismiss="modal">
                                {{ __('Cancel') }}
                            </x-secondary-button>
                        </div>
                    </x-modal>

                    <div class="d-flex justify-content-center bg-light rounded shadow-sm">
                        <button
                            @if ($article->author->id != Auth::id())
                                wire:click="vote({{ !$userVote ? App\VoteStatus::Upvote : ($userVote && $userVote->status == App\VoteStatus::Upvote ? App\VoteStatus::Null : App\VoteStatus::Upvote) }})"
                            @endif
                            class="btn col-6" role="button" role data-bs-toggle="tooltip" data-bs-title="Upvote"
                            @disabled($article->author->id == Auth::id())
                        >
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    fill="currentColor" class="bi bi-hand-thumbs-up" viewBox="0 0 16 16">
                                    <symbol id="u-unfill">
                                        <path
                                            d="M8.864.046C7.908-.193 7.02.53 6.956 1.466c-.072 1.051-.23 2.016-.428 2.59-.125.36-.479 1.013-1.04 1.639-.557.623-1.282 1.178-2.131 1.41C2.685 7.288 2 7.87 2 8.72v4.001c0 .845.682 1.464 1.448 1.545 1.07.114 1.564.415 2.068.723l.048.03c.272.165.578.348.97.484.397.136.861.217 1.466.217h3.5c.937 0 1.599-.477 1.934-1.064a1.86 1.86 0 0 0 .254-.912c0-.152-.023-.312-.077-.464.201-.263.38-.578.488-.901.11-.33.172-.762.004-1.149.069-.13.12-.269.159-.403.077-.27.113-.568.113-.857 0-.288-.036-.585-.113-.856a2 2 0 0 0-.138-.362 1.9 1.9 0 0 0 .234-1.734c-.206-.592-.682-1.1-1.2-1.272-.847-.282-1.803-.276-2.516-.211a10 10 0 0 0-.443.05 9.4 9.4 0 0 0-.062-4.509A1.38 1.38 0 0 0 9.125.111zM11.5 14.721H8c-.51 0-.863-.069-1.14-.164-.281-.097-.506-.228-.776-.393l-.04-.024c-.555-.339-1.198-.731-2.49-.868-.333-.036-.554-.29-.554-.55V8.72c0-.254.226-.543.62-.65 1.095-.3 1.977-.996 2.614-1.708.635-.71 1.064-1.475 1.238-1.978.243-.7.407-1.768.482-2.85.025-.362.36-.594.667-.518l.262.066c.16.04.258.143.288.255a8.34 8.34 0 0 1-.145 4.725.5.5 0 0 0 .595.644l.003-.001.014-.003.058-.014a9 9 0 0 1 1.036-.157c.663-.06 1.457-.054 2.11.164.175.058.45.3.57.65.107.308.087.67-.266 1.022l-.353.353.353.354c.043.043.105.141.154.315.048.167.075.37.075.581 0 .212-.027.414-.075.582-.05.174-.111.272-.154.315l-.353.353.353.354c.047.047.109.177.005.488a2.2 2.2 0 0 1-.505.805l-.353.353.353.354c.006.005.041.05.041.17a.9.9 0 0 1-.121.416c-.165.288-.503.56-1.066.56z" />
                                    </symbol>

                                    <symbol id="u-fill">
                                        <path
                                            d="M6.956 1.745C7.021.81 7.908.087 8.864.325l.261.066c.463.116.874.456 1.012.965.22.816.533 2.511.062 4.51a10 10 0 0 1 .443-.051c.713-.065 1.669-.072 2.516.21.518.173.994.681 1.2 1.273.184.532.16 1.162-.234 1.733q.086.18.138.363c.077.27.113.567.113.856s-.036.586-.113.856c-.039.135-.09.273-.16.404.169.387.107.819-.003 1.148a3.2 3.2 0 0 1-.488.901c.054.152.076.312.076.465 0 .305-.089.625-.253.912C13.1 15.522 12.437 16 11.5 16H8c-.605 0-1.07-.081-1.466-.218a4.8 4.8 0 0 1-.97-.484l-.048-.03c-.504-.307-.999-.609-2.068-.722C2.682 14.464 2 13.846 2 13V9c0-.85.685-1.432 1.357-1.615.849-.232 1.574-.787 2.132-1.41.56-.627.914-1.28 1.039-1.639.199-.575.356-1.539.428-2.59z" />
                                    </symbol>

                                    <use
                                        href="{{ $userVote && $userVote->status == App\VoteStatus::Upvote ? '#u-fill' : '#u-unfill' }}">
                                </svg>
                            </span>

                            {{ $upvote_count }}
                        </button>

                        <button data-bs-toggle="tooltip" data-bs-title="Downvote"
                            @if ($article->author->id != Auth::id())
                                wire:click="vote({{ !$userVote ? App\VoteStatus::Downvote : ($userVote && $userVote->status == App\VoteStatus::Downvote ? App\VoteStatus::Null : App\VoteStatus::Downvote) }})"
                            @endif
                            class="btn col-6"
                            @disabled($article->author->id == Auth::id())
                            role="button">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    fill="currentColor" class="bi bi-hand-thumbs-down" viewBox="0 0 16 16">
                                    <symbol id="d-unfill">
                                        <path
                                            d="M8.864 15.674c-.956.24-1.843-.484-1.908-1.42-.072-1.05-.23-2.015-.428-2.59-.125-.36-.479-1.012-1.04-1.638-.557-.624-1.282-1.179-2.131-1.41C2.685 8.432 2 7.85 2 7V3c0-.845.682-1.464 1.448-1.546 1.07-.113 1.564-.415 2.068-.723l.048-.029c.272-.166.578-.349.97-.484C6.931.08 7.395 0 8 0h3.5c.937 0 1.599.478 1.934 1.064.164.287.254.607.254.913 0 .152-.023.312-.077.464.201.262.38.577.488.9.11.33.172.762.004 1.15.069.13.12.268.159.403.077.27.113.567.113.856s-.036.586-.113.856c-.035.12-.08.244-.138.363.394.571.418 1.2.234 1.733-.206.592-.682 1.1-1.2 1.272-.847.283-1.803.276-2.516.211a10 10 0 0 1-.443-.05 9.36 9.36 0 0 1-.062 4.51c-.138.508-.55.848-1.012.964zM11.5 1H8c-.51 0-.863.068-1.14.163-.281.097-.506.229-.776.393l-.04.025c-.555.338-1.198.73-2.49.868-.333.035-.554.29-.554.55V7c0 .255.226.543.62.65 1.095.3 1.977.997 2.614 1.709.635.71 1.064 1.475 1.238 1.977.243.7.407 1.768.482 2.85.025.362.36.595.667.518l.262-.065c.16-.04.258-.144.288-.255a8.34 8.34 0 0 0-.145-4.726.5.5 0 0 1 .595-.643h.003l.014.004.058.013a9 9 0 0 0 1.036.157c.663.06 1.457.054 2.11-.163.175-.059.45-.301.57-.651.107-.308.087-.67-.266-1.021L12.793 7l.353-.354c.043-.042.105-.14.154-.315.048-.167.075-.37.075-.581s-.027-.414-.075-.581c-.05-.174-.111-.273-.154-.315l-.353-.354.353-.354c.047-.047.109-.176.005-.488a2.2 2.2 0 0 0-.505-.804l-.353-.354.353-.354c.006-.005.041-.05.041-.17a.9.9 0 0 0-.121-.415C12.4 1.272 12.063 1 11.5 1" />
                                    </symbol>

                                    <symbol id="d-fill">
                                        <path
                                            d="M6.956 14.534c.065.936.952 1.659 1.908 1.42l.261-.065a1.38 1.38 0 0 0 1.012-.965c.22-.816.533-2.512.062-4.51q.205.03.443.051c.713.065 1.669.071 2.516-.211.518-.173.994-.68 1.2-1.272a1.9 1.9 0 0 0-.234-1.734c.058-.118.103-.242.138-.362.077-.27.113-.568.113-.856 0-.29-.036-.586-.113-.857a2 2 0 0 0-.16-.403c.169-.387.107-.82-.003-1.149a3.2 3.2 0 0 0-.488-.9c.054-.153.076-.313.076-.465a1.86 1.86 0 0 0-.253-.912C13.1.757 12.437.28 11.5.28H8c-.605 0-1.07.08-1.466.217a4.8 4.8 0 0 0-.97.485l-.048.029c-.504.308-.999.61-2.068.723C2.682 1.815 2 2.434 2 3.279v4c0 .851.685 1.433 1.357 1.616.849.232 1.574.787 2.132 1.41.56.626.914 1.28 1.039 1.638.199.575.356 1.54.428 2.591" />
                                    </symbol>

                                    <use
                                        href="{{ $userVote && $userVote->status == App\VoteStatus::Downvote ? '#d-fill' : '#d-unfill' }}">
                                </svg>
                            </span>

                            {{ $downvote_count }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8 mx-auto">
        <div class="card border-0 shadow-sm rounded">
            <div class="card-body">
                <h4 class="text-muted">
                    {{ __('Comments (' . $comments->total() . ')') }}
                </h4>

                <hr>

                @if (Session::has('comment_limit'))
                    <div class="alert alert-danger" role="alert">
                        {{ Session::get('comment_limit') }}
                    </div>
                @else
                    <div class="text-center">
                        <x-button data-bs-toggle="modal" data-bs-target="#modal-id-commentForm">
                            {{ __('Create New Comment') }}
                        </x-button>
                    </div>
                @endif

                <x-modal wire:model="commentForm" id="commentForm">
                    <div class="modal-header">
                        Create New Comment
                    </div>

                    <form wire:submit="postComment">
                        <div class="modal-body">
                            <textarea class="form-control" wire:model="content" placeholder="Type your comment" cols="30" rows="10"
                                required></textarea>
                        </div>

                        <div class="modal-footer">
                            <x-secondary-button data-bs-dismiss="modal">
                                {{ __('Cancel') }}
                            </x-secondary-button>

                            <x-button>
                                {{ __('Submit') }}
                            </x-button>
                        </div>
                    </form>
                </x-modal>

                <hr>

                <div class="d-grid gap-3 mb-3 text-break">
                    @forelse ($comments as $row)
                        <div class="px-4 py-3 bg-light rounded-4 shadow-sm">
                            <div class="d-md-flex d-grid gap-1 gap-md-0 justify-content-md-between mb-2">
                                <div>
                                    <a class="text-decoration-none" href="">
                                        <img class="rounded-circle" src="{{ $row->user->profile_photo_url }}"
                                            width="35" height="35" alt="">

                                        <span>{{ $row->user->name }}</span>
                                    </a>

                                    <span class="text-muted small">{{ '@' . $row->user->nickname }}</span>
                                </div>

                                <div>
                                    <span class="text-muted small">{{ $row->created_at->diffForHumans() }}</span>
                                </div>
                            </div>

                            <p>{{ $row->content }}</p>

                            <div class="d-flex small">
                                <div x-data="{
                                    o() {
                                        $wire.set('commentId', {{ $row->id }})
                                        $wire.set('content', '{{ '@' . $row->user->name . ': ' }}')
                                    }
                                }" class="link-primary" @click="o"
                                    data-bs-toggle="modal" data-bs-target="#modal-id-commentForm" role="button">
                                    Reply</div>
                            </div>
                        </div>

                        @foreach ($row->replies()->cursorPaginate(5) as $reply)
                            <div class="ps-5">
                                <div class="px-4 py-3 bg-secondary bg-opacity-25 rounded-4 shadow-sm">
                                    <div class="d-md-flex d-grid gap-1 gap-md-0 justify-content-md-between mb-2">
                                        <div>
                                            <a class="text-decoration-none" href="">
                                                <img class="rounded-circle"
                                                    src="{{ $reply->user->profile_photo_url }}" width="35"
                                                    height="35" alt="">

                                                <span>{{ $reply->user->name }}</span>
                                            </a>

                                            <span class="text-muted small">{{ '@' . $reply->user->nickname }}</span>
                                        </div>

                                        <div>
                                            <span
                                                class="text-muted small">{{ $reply->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>

                                    <p>{{ $reply->content }}</p>

                                    <div class="d-flex small">
                                        <div x-data="{
                                            o() {
                                                $wire.set('commentId', {{ $reply->comment_id }})
                                                $wire.set('content', '{{ '@' . $reply->user->name . ': ' }}')
                                            }
                                        }" class="link-primary" @click="o"
                                            data-bs-toggle="modal" data-bs-target="#modal-id-commentForm"
                                            role="button">Reply</div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @empty
                        <div class="text-center text-muted">
                            {{ __('No comments found.') }}
                        </div>
                    @endforelse
                </div>

                {{ $comments->links() }}
            </div>
        </div>
    </div>
</div>
