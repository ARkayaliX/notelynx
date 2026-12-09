<div>
    <form wire:submit="{{ 'publishArticle' }}">
        <div class="mb-3">
            <div class="col-md-6 mx-auto">
                <div class="card border-0 rounded shadow-sm">
                    <div class="card-body">
                        <x-input @class(['form-control-lg', 'is-invalid' => $errors->has('title')]) wire:model="title" placeholder="{{ __('Article Title') }}"
                            required />
                        <x-input-error for="title" />
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-3">
            <div class="col-md-6 mx-auto">
                <div class="card border-0 rounded shadow-sm">
                    <div class="card-body">
                        <x-label>
                            {{ __('Article Image:') }}
                        </x-label>

                        <x-input @class(['is-invalid' => $errors->has('photo')]) wire:model.live="photo" type="file" />

                        <div class="d-flex mt-3 justify-content-center">
                            <div class="bg-secondary bg-opacity-10 shadow-sm p-3 rounded">
                                @if ($photo)
                                    <svg width="100%" height="200" alt="...">
                                        <image href="{{ $photo->temporaryUrl() }}" width="100%" height="100%">
                                        </image>
                                    </svg>
                                @elseif ($id && $checkPhoto)
                                    <svg width="100%" height="200" alt="...">
                                        <image href="{{ $checkPhoto }}" width="100%" height="100%">
                                        </image>
                                    </svg>
                                @else
                                    <div class="text-muted">
                                        {{ __('No Image To Preview') }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        <x-input-error for="photo" />
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <div class="card border-0 rounded shadow-sm">
                <div wire:ignore class="card-body">
                    <textarea wire:model="content" id="textarea-editor" name="textarea-editor" max="100000"
                        placeholder="{{ __('Article Content') }}" rows="8"></textarea>
                    <x-input-error class="d-block" for="content" />
                </div>
            </div>
        </div>

        @if ($this->id)
            <div class="mb-4">
                <div class="d-md-flex justify-content-md-center text-center">
                    <div class="card border-0 rounded shadow-sm">
                        <div class="card-body">
                            <h4>
                                <span @class([
                                    'badge',
                                    'bg-primary' => $this->status == App\ArticleStatus::Published,
                                    'bg-warning' => $this->status == App\ArticleStatus::Draft,
                                ])>{{ $this->status->name }}</span>
                            </h4>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="d-md-flex justify-content-center">
            <div class="card border-0 rounded shadow-sm">
                <div class="card-body">
                    <div class="d-flex gap-2 flex-column-reverse flex-md-row">
                        <x-secondary-button x-data="{
                            o() {
                                var con = confirm('Are you sure to delete article?')

                                if (con) { $wire.call('cancelArticle') }
                            }
                        }" @click="o" wire:click.stop class="btn-lg">
                            {{ __('Cancel Article') }}
                        </x-secondary-button>

                        <x-danger-button wire:click.stop="saveDraft" class="btn-lg">
                            {{ __('Save as draft') }}
                        </x-danger-button>

                        <x-button class="btn-lg" wire:loading.attr="disabled" wire:target="photo">
                            {{ __('Publish') }}
                        </x-button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
