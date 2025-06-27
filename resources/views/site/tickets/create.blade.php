@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="title_block"><h2>Создать новую претензию</h2></div>
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="content_block">
                    <div class="claim_detail claim_edit">
                        <div class="add_claim new_claim">
                            <p>В этом текстовом поле вы можете написать текст ответа </p>
                            <form action="{{ route('user.tickets.store') }}" method="POST">
                                @csrf

                                <div class="input-group claim-group">
                                    <input type="text" id="title" name="title" placeholder="Тема претензии" required>
                                </div>

                                <textarea id="description" name="description" rows="5" placeholder="Описание претензии" required></textarea>

                                <div class="form-group select-group">
                                    <select id="priority" name="priority" class="form-control" required>
                                        <option value="{{ config('ticket.priority.low') }}">Низкий</option>
                                        <option value="{{ config('ticket.priority.middle') }}">Средний</option>
                                        <option value="{{ config('ticket.priority.high') }}">Высокий</option>
                                    </select>
                                </div>

                                <div class="btn_claim">
                                    <div class="claim_list">
                                        <a href="{{ route('user.tickets.index') }}">Список претензий</a>
                                    </div>
                                    <div class="add_answer">
                                        <button>Отправить ответ</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
