<div xmlns:flux="http://www.w3.org/1999/html">

    <flux:modal name="edit-post" class="md:w-96">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Edit Post</flux:heading>
                <flux:text class="mt-2">Edit details about the post, let's edit all the details.</flux:text>
            </div>

            <flux:input wire:model="title" label="Title" placeholder="Post Title" />

            <flux:textarea wire:model="body" label="Body" placeholder="Body" />

            <div class="flex">
                <flux:spacer />

                <flux:button type="submit" variant="primary" wire:click="updatePost">Update</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
