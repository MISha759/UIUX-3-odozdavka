@extends('admin.layout')

@section('content')
    <h2>User Details</h2>
    
    <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0;">
        <div style="display: grid; grid-template-columns: 200px 1fr; gap: 15px; align-items: center;">
            <strong>ID:</strong>
            <span>{{ $user->id }}</span>
            
            <strong>Name:</strong>
            <span>{{ $user->name }}</span>
            
            <strong>Email:</strong>
            <span>{{ $user->email }}</span>
            
            <strong>Admin Status:</strong>
            <span>
                @if($user->is_admin)
                    <span style="color: #28a745; font-weight: bold;">Administrator</span>
                @else
                    <span style="color: #6c757d;">Regular User</span>
                @endif
            </span>
            
            <strong>Email Verified:</strong>
            <span>
                @if($user->email_verified_at)
                    <span style="color: #28a745;">Verified on {{ $user->email_verified_at->format('M j, Y H:i') }}</span>
                @else
                    <span style="color: #dc3545;">Not Verified</span>
                @endif
            </span>
            
            <strong>Created At:</strong>
            <span>{{ $user->created_at->format('M j, Y H:i') }}</span>
            
            <strong>Updated At:</strong>
            <span>{{ $user->updated_at->format('M j, Y H:i') }}</span>
        </div>
    </div>

    <div style="margin: 20px 0;">
        <a href="{{ route('admin.users') }}" class="btn btn-primary">Back to Users</a>
        
        <form method="POST" action="{{ route('admin.user.toggle-admin', $user) }}" style="display: inline; margin-left: 10px;">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-warning">
                {{ $user->is_admin ? 'Remove Admin Privileges' : 'Grant Admin Privileges' }}
            </button>
        </form>
        
        @if($user->id !== request()->user()->id)
        <form method="POST" action="{{ route('admin.user.delete', $user) }}" style="display: inline; margin-left: 10px;" 
              onsubmit="return confirm('Are you sure you want to delete this user? This action cannot be undone.')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Delete User</button>
        </form>
        @endif
    </div>
@endsection