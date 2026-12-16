@props(['idea' => new App\Models\Idea()])

<x-modal
    name="{{ $idea->exists ? 'edit-idea' : 'create-idea' }}"
    title="{{ $idea->exists ? 'Edit Idea' : 'New Idea' }}"
>
    <form
        x-data="{
            status: @js(old('status', $idea->status->value)),
            newLink: '',
            links: @js(old('links', $idea->links?->toArray() ?? [])),
            newStep: '',
            steps: @js(old('steps', $idea->steps->map->only(['id', 'description', 'completed']))),
        }"
        method="POST"
        action="{{ $idea->exists ? route('idea.update', $idea) : route('idea.store') }}"
        enctype="multipart/form-data"
    >
        @csrf

        @if ($idea->exists)
            @method('PATCH')
        @endif

        <div class="space-y-6">
            <x-form.field
                label="Title"
                name="title"
                placeholder="Enter a title for your idea"
                autofocus
                required
                :value="$idea->title"
            />

            <div class="space-y-2">
                <label for="status" class="label">Status</label>

                <div class="flex gap-x-3">
                    @foreach(App\IdeaStatus::cases() as $status)
                        <button
                            type="button"
                            @click="status = @js($status->value)"
                            data-test="button-status-{{ $status->value }}"
                            class="btn flex-1 h-10"
                            :class="{ 'btn-outlined': status !== @js($status->value) }"
                        >
                            {{ $status->label() }}
                        </button>
                    @endforeach

                    <input type="hidden" name="status" :value="status"/>
                </div>

                <x-form.error name="status"/>
            </div>

            <x-form.field
                label="Description"
                name="description"
                type="textarea"
                placeholder="Describe your idea..."
                :value="$idea->description"
            />

            <div class="space-y-2">
                <label for="image" class="label">Featured Image</label>

                @if ($idea->image_path)
                    <div class="space-y-2">
                        <img src="{{ asset('storage/' . $idea->image_path) }}"
                             class="w-full h-48 object-cover rounded-lg" alt=""/>
                        <button class="btn btn-outlined h-10 w-full" form="delete-image-form">
                            Remove Image
                        </button>
                    </div>
                @else
                    <input type="file" id="image" name="image" accept="image/*"/>
                @endif

                <x-form.error name="image"/>
            </div>

            <div>
                <fieldset class="space-y-3">
                    <legend class="label">Actionable Steps</legend>

                    <template x-for="(step, index) in steps" :key="step.id ?? `new-${index}`">
                        <div class="flex items-center gap-x-2">
                            <input :name="`steps[${index}][description]`" :value="step.description" class="input" readonly/>
                            <input type="hidden" :name="`steps[${index}][completed]`" :value="step.completed ? 1 : 0"/>

                            <button
                                type="button"
                                @click="steps.splice(index, 1)"
                                aria-label="Remove step"
                                class="form-muted-icon"
                            >
                                <x-icons.close/>
                            </button>
                        </div>
                    </template>

                    <div class="flex items-center gap-x-2">
                        <input
                            x-model="newStep"
                            id="new-step"
                            data-test="new-step"
                            placeholder="What needs to be done?"
                            class="input flex-1"
                            spellcheck="false"
                        />
                        <button
                            type="button"
                            @click="steps.push({ description: newStep.trim(), completed: false}); newStep = '';"
                            :disabled="newStep.trim().length === 0"
                            aria-label="Add a new step"
                            data-test="add-new-step"
                            class="form-muted-icon"
                        >
                            <x-icons.close class="rotate-45"/>
                        </button>
                    </div>
                </fieldset>
            </div>


            <div>
                <fieldset class="space-y-3">
                    <legend class="label">Links</legend>

                    <template x-for="(link, index) in links" :key="link">
                        <div class="flex items-center gap-x-2">
                            <input name="links[]" :value="link" class="input" readonly/>

                            <button
                                type="button"
                                @click="links.splice(index, 1)"
                                aria-label="Remove link"
                                class="form-muted-icon"
                            >
                                <x-icons.close/>
                            </button>
                        </div>
                    </template>

                    <div class="flex items-center gap-x-2">
                        <input
                            x-model="newLink"
                            type="url"
                            id="new-link"
                            data-test="new-link"
                            placeholder="http://example.com"
                            autocomplete="url"
                            class="input flex-1"
                            spellcheck="false"
                        />
                        <button
                            type="button"
                            @click="links.push(newLink.trim()); newLink = '';"
                            :disabled="newLink.trim().length === 0"
                            aria-label="Add a new link"
                            data-test="add-new-link"
                            class="form-muted-icon"
                        >
                            <x-icons.close class="rotate-45"/>
                        </button>
                    </div>
                </fieldset>
            </div>

            <div class="flex justify-end gap-x-5">
                <button type="button" @click="$dispatch('close-modal')">Cancel</button>
                <button type="submit" class="btn">{{ $idea->exists ? 'Update' : 'Create' }}</button>
            </div>
        </div>

    </form>

    @if ($idea->image_path)
        <form method="POST" action="{{ route('idea.image.destroy', $idea) }}" id="delete-image-form">
            @csrf
            @method('DELETE')
        </form>
    @endif
</x-modal>
