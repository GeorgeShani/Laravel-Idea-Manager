<x-layout>
    <x-form
        action="/profile"
        method="POST"
        title="Edit your account"
        description="Need to make a tweek?"
    >
        @csrf
        @method('PATCH')

        <x-form.field label="Name" name="name" :value="$user->name" />
        <x-form.field label="Email" type="email" name="email" :value="$user->email"/>

        <x-form.field label="New Password" type="password" name="password"/>

        <x-form.button title="Update Account" />
    </x-form>
</x-layout>
