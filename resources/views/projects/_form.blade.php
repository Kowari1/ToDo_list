<form method="POST" action="{{ $route }}">
    @csrf
    @if(isset($method))
        @method($method)
    @endif

    <div class="mb-3">
        <label for="name" class="form-label">Название проекта <span class="text-danger">*</span></label>
        <input
            type="text"
            name="name"
            id="name"
            class="form-control @error('name') is-invalid @enderror"
            value="{{ old('name', $project->name ?? '') }}"
            required
            maxlength="100"
        >
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Описание</label>
        <textarea
            name="description"
            id="description"
            class="form-control @error('description') is-invalid @enderror"
            rows="3"
        >{{ old('description', $project->description ?? '') }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">
            @if(isset($project))
                <i class="bi bi-check2-circle"></i> Сохранить
            @else
                <i class="bi bi-plus-circle"></i> Создать
            @endif
        </button>
        <a href="{{ route('projects.index') }}" class="btn btn-secondary">Отмена</a>
    </div>
</form>
