<x-layout>
    <x-form
        action="/register"
        method="POST"
        title="Register an account"
        description="Start tracking your ideas today."
    >
        @csrf

        <x-form.field label="Name" name="name" />
        <x-form.field label="Email" type="email" name="email"/>
        <x-form.field label="Password" type="password" name="password"/>

        <x-form.button title="Create Account" />
    </x-form>
</x-layout>
