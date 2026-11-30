@extends('layouts.app')

@section('title', 'Редагування користувача')

@section('content')
    <style>
        .edit-card {
            max-width: 540px;
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.06);
            padding: 24px;
        }

        .edit-title {
            margin: 0 0 20px;
            font-size: 20px;
            font-weight: 600;
            color: #1e293b;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            font-size: 14px;
            color: #334155;
            margin-bottom: 6px;
        }

        .form-control {
            width: 100%;
            box-sizing: border-box;
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
        }

        .roles-group {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            margin-top: 6px;
        }

        .role-check {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
            color: #0f172a;
            cursor: pointer;
        }

        .error-box {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 10px 14px;
            border-radius: 6px;
            margin-bottom: 16px;
            font-size: 14px;
        }

        .error-box p {
            margin: 4px 0;
        }

        .btn-row {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-save {
            background-color: #2c3e50;
            color: #ffffff;
            border: none;
            padding: 9px 16px;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
        }

        .btn-cancel {
            display: inline-block;
            background-color: #e2e8f0;
            color: #334155;
            text-decoration: none;
            padding: 9px 16px;
            border-radius: 6px;
            font-size: 14px;
        }
    </style>

    <div class="edit-card">
        <h1 class="edit-title">Редагування: {{ $user->name }}</h1>

        @if ($errors->any())
            <div class="error-box">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('users.update', $user) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Ім'я</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}">
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $user->email) }}">
            </div>

            <div class="form-group">
                <label>Ролі користувача</label>
                <div class="roles-group">
                    @foreach ($roles as $role)
                        <label class="role-check">
                            <input
                                type="checkbox"
                                name="roles[]"
                                value="{{ $role }}"
                                @checked(in_array($role, old('roles', $selected), true))
                            >
                            {{ $role }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="btn-row">
                <button type="submit" class="btn-save">Зберегти</button>
                <a href="{{ route('users.index') }}" class="btn-cancel">Скасувати</a>
            </div>
        </form>
    </div>
@endsection
