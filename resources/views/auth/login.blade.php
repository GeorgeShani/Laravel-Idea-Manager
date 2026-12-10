<x-layout>
    <x-form
        action="/login"
        method="POST"
        title="Register an account"
        description="Start tracking your ideas today."
    >
        @csrf

        <x-form.field label="Email" type="email" name="email"/>
        <x-form.field label="Password" type="password" name="password"/>

        <x-form.button title="Sign In" />
    </x-form>
</x-layout>
