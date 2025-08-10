<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="mb-3">
    <label>Serial Number</label>
    <input type="text" name="serial_number" value="{{ old('serial_number', $personnel->serial_number ?? '') }}" class="form-control">
</div>
<div class="mb-3">
    <label>Name</label>
    <input type="text" name="name" value="{{ old('name', $personnel->name ?? '') }}" class="form-control">
</div>
<div class="mb-3">
    <label>Rank</label>
    <input type="text" name="rank" value="{{ old('rank', $personnel->rank ?? '') }}" class="form-control">
</div>
<div class="mb-3">
    <label>Position</label>
    <input type="text" name="position" value="{{ old('position', $personnel->position ?? '') }}" class="form-control">
</div>
<div class="mb-3">
    <label>Department</label>
    <input type="text" name="department" value="{{ old('department', $personnel->department ?? '') }}" class="form-control">
</div>
<div class="mb-3">
    <label>Status</label>
    <input type="text" name="status" value="{{ old('status', $personnel->status ?? '') }}" class="form-control">
</div>
