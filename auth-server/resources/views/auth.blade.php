<form method="POST" action="{{ route('passport.authorizations.approve') }}">
    @csrf
    <input type="hidden" name="state" value="{{ request()->get('state') }}">
    <input type="hidden" name="client_id" value="{{ request()->get('client_id') }}">
    <input type="hidden" name="auth_token" value="{{ request()->session()->get('authToken') }}">

    <button type="submit">Approve</button>
</form>

<form method="POST" action="{{ route('passport.authorizations.deny') }}">
    @csrf
    @method('DELETE')
    <input type="hidden" name="state" value="{{ request()->get('state') }}">
    <input type="hidden" name="client_id" value="{{ request()->get('client_id') }}">
    <input type="hidden" name="auth_token" value="{{ request()->session()->get('authToken') }}">

    <button type="submit">Deny</button>
</form>
