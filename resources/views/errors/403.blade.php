<x-app-layout>
    <div class="error-container">
        <h1 class="error-code">403</h1>
        <p class="error-message">Forbidden: You don't have permission to access this resource.</p>
        <a href="{{ route('note.index') }}" class="back-home-btn">Back to Notes</a>
    </div>
</x-app-layout>
