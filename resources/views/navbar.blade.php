<nav style="background: white; padding: 15px 30px; border-radius: 10px; margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center;">
    <h2 style="color: #667eea;">Novi Anggraeni</h2>
    <div>
        <a href="{{ route('home') }}" style="color: #667eea; text-decoration: none; margin: 0 10px;">Home</a>
        <a href="{{ route('about') }}" style="color: #667eea; text-decoration: none; margin: 0 10px;">About</a>
        <a href="{{ route('skills') }}" style="color: #667eea; text-decoration: none; margin: 0 10px;">Skills</a>
        <a href="{{ route('experiences') }}" style="color: #667eea; text-decoration: none; margin: 0 10px;">Experiences</a>
        <a href="{{ route('projects') }}" style="color: #667eea; text-decoration: none; margin: 0 10px;">Projects</a>
        <a href="{{ route('contact') }}" style="color: #667eea; text-decoration: none; margin: 0 10px;">Contact</a>
        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
            @csrf
            <button type="submit" style="background: #dc3545; color: white; border: none; padding: 8px 20px; border-radius: 5px; cursor: pointer; margin-left: 10px;">Logout</button>
        </form>
    </div>
</nav>