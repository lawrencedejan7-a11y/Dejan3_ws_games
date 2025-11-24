<x-layout>
    <x-slot:subtitle>
        Games
    </x-slot>
    <h2>Games</h2>
    <form method= "GET" action={{ url('admin/games') }}>
        <input type="search" name="search" placeholder="Search games...">>
        <button type="submit">Search</button>
    </form>
    <table id="adminTBL">
