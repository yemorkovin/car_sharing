@extends('layouts.app')

@section('title', 'Редактирование профиля')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Редактирование профиля</h4>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    <div class="row mb-3">
                        <label for="name" class="col-md-4 col-form-label text-md-end">Имя</label>

                        <div class="col-md-6">
                            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" 
                                   name="name" value="{{ old('name', auth()->user()->name) }}" required autocomplete="name">

                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="email" class="col-md-4 col-form-label text-md-end">Email</label>

                        <div class="col-md-6">
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                                   name="email" value="{{ old('email', auth()->user()->email) }}" required autocomplete="email">

                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="phone" class="col-md-4 col-form-label text-md-end">Телефон</label>

                        <div class="col-md-6">
                            <input id="phone" type="tel" class="form-control @error('phone') is-invalid @enderror" 
                                   name="phone" value="{{ old('phone', auth()->user()->phone) }}" autocomplete="tel">

                            @error('phone')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="current_password" class="col-md-4 col-form-label text-md-end">Текущий пароль</label>

                        <div class="col-md-6">
                            <input id="current_password" type="password" 
                                   class="form-control @error('current_password') is-invalid @enderror" 
                                   name="current_password" autocomplete="current-password">

                            @error('current_password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                            <small class="form-text text-muted">
                                Требуется для подтверждения изменений
                            </small>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="new_password" class="col-md-4 col-form-label text-md-end">Новый пароль</label>

                        <div class="col-md-6">
                            <input id="new_password" type="password" 
                                   class="form-control @error('new_password') is-invalid @enderror" 
                                   name="new_password" autocomplete="new-password">

                            @error('new_password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="new_password_confirmation" class="col-md-4 col-form-label text-md-end">Подтверждение нового пароля</label>

                        <div class="col-md-6">
                            <input id="new_password_confirmation" type="password" class="form-control" 
                                   name="new_password_confirmation" autocomplete="new-password">
                        </div>
                    </div>

                    <div class="row mb-0">
                        <div class="col-md-6 offset-md-4">
                            <button type="submit" class="btn btn-primary">
                                Сохранить изменения
                            </button>
                            <a href="{{ route('cars.index') }}" class="btn btn-secondary">Отмена</a>
                        </div>
                    </div>
                </form>

                <hr class="my-4">

                <div class="d-flex justify-content-end">
                    <form method="POST" action="{{ route('profile.destroy') }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" 
                                onclick="return confirm('Вы уверены, что хотите удалить аккаунт? Это действие нельзя отменить.')">
                            Удалить аккаунт
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection