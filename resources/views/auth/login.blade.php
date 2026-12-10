<x-layout>
    <x-form
        action="/login"
        method="POST"
        title="Welcome back"
        description="Sign in to pick up where you left off with your ideas."
    >
        @csrf

        <x-form.field label="Email" type="email" name="email"/>
        <x-form.field label="Password" type="password" name="password"/>

        <x-form.button title="Sign In" data-test="login-button" />
    </x-form>
</x-layout>
