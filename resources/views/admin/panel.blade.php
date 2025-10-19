@extends('admin.layout')

@section('content')
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px;">
        <!-- Users Section -->
        <div>
            <h2>User Management</h2>
            
            <div style="max-height: 600px; overflow-y: auto; border: 1px solid #ddd; border-radius: 8px;">
                <table style="width: 100%; margin: 0;">
                    <thead style="position: sticky; top: 0; background: #f8f9fa;">
                        <tr>
                            <th style="padding: 12px 8px; font-size: 14px;">Name</th>
                            <th style="padding: 12px 8px; font-size: 14px;">Email</th>
                            <th style="padding: 12px 8px; font-size: 14px;">Admin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 8px; font-size: 13px;">{{ $user->name }}</td>
                            <td style="padding: 8px; font-size: 13px;">{{ $user->email }}</td>
                            <td style="padding: 8px; font-size: 13px;">
                                @if($user->is_admin)
                                    <span style="color: #28a745; font-weight: bold;">Yes</span>
                                @else
                                    <span style="color: #6c757d;">No</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div style="margin-top: 15px;">
                {{ $users->links() }}
            </div>
        </div>

        <!-- Registration Keys Section -->
        <div>
            <h2>Registration Keys</h2>
            
            <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
                <h3 style="margin-top: 0; font-size: 16px;">Generate New Key</h3>
                <form method="POST" action="{{ route('admin.user.generate-key') }}" style="display: flex; gap: 10px; align-items: end;">
                    @csrf
                    <div style="flex: 1;">
                        <label for="expires_in_days" style="display: block; margin-bottom: 5px; font-size: 13px; font-weight: bold;">Expires in days:</label>
                        <input 
                            type="number" 
                            id="expires_in_days" 
                            name="expires_in_days" 
                            min="1" 
                            max="365"
                            placeholder="Never expires"
                            style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; font-size: 13px; box-sizing: border-box;"
                        >
                    </div>
                    <button type="submit" class="btn btn-primary" style="padding: 8px 16px; font-size: 13px;">Generate</button>
                </form>
            </div>
            
            <div style="max-height: 500px; overflow-y: auto; border: 1px solid #ddd; border-radius: 8px;">
                <table style="width: 100%; margin: 0;">
                    <thead style="position: sticky; top: 0; background: #f8f9fa;">
                        <tr>
                            <th style="padding: 12px 8px; font-size: 14px;">Key</th>
                            <th style="padding: 12px 8px; font-size: 14px;">Status</th>
                            <th style="padding: 12px 8px; font-size: 14px;">Used By</th>
                            <th style="padding: 12px 8px; font-size: 14px;">Expires</th>
                            <th style="padding: 12px 8px; font-size: 14px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($keys as $key)
                        <tr style="border-bottom: 1px solid #eee; {{ $key->is_used ? 'opacity: 0.6;' : '' }}">
                            <td style="padding: 8px; font-size: 11px; font-family: monospace;">
                                <code style="background: #e9ecef; padding: 2px 4px; border-radius: 2px;">
                                    {{ $key->key }}
                                </code>
                            </td>
                            <td style="padding: 8px; font-size: 12px;">
                                @if($key->is_used)
                                    <span style="color: #6c757d; font-weight: bold;">Used</span>
                                @elseif($key->expires_at && $key->expires_at->isPast())
                                    <span style="color: #dc3545; font-weight: bold;">Expired</span>
                                @else
                                    <span style="color: #28a745; font-weight: bold;">Active</span>
                                @endif
                            </td>
                            <td style="padding: 8px; font-size: 12px;">
                                @if($key->user)
                                    {{ $key->user->name }}
                                @else
                                    <span style="color: #6c757d;">-</span>
                                @endif
                            </td>
                            <td style="padding: 8px; font-size: 12px;">
                                @if($key->expires_at)
                                    {{ $key->expires_at->format('M j') }}
                                @else
                                    <span style="color: #6c757d;">Never</span>
                                @endif
                            </td>
                            <td style="padding: 8px;">
                                @if(!$key->is_used)
                                <form method="POST" action="{{ route('admin.user.delete-key', $key) }}" style="display: inline;" 
                                      onsubmit="return confirm('Delete this key?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn" style="padding: 4px 8px; font-size: 12px; background: #dc3545; color: white; border: none; border-radius: 3px; cursor: pointer;">Delete</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                        
                        @if($keys->isEmpty())
                        <tr>
                            <td colspan="5" style="text-align: center; color: #6c757d; padding: 20px; font-size: 13px;">
                                No registration keys found.
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            
            <div style="margin-top: 15px;">
                {{ $keys->links() }}
            </div>
        </div>
    </div>

    <div style="background: #e3f2fd; padding: 20px; border-radius: 8px; border: 1px solid #2196f3; margin-top: 30px;">
        <h3 style="margin-top: 0; color: #1565c0; font-size: 16px;">Quick Tips:</h3>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; color: #1565c0; font-size: 13px;">
            <div>
                <strong>User Management:</strong>
                <ul style="margin: 5px 0; padding-left: 20px;">
                    <li>Toggle admin status with one click</li>
                    <li>View detailed user information</li>
                    <li>Cannot delete your own account</li>
                </ul>
            </div>
            <div>
                <strong>Registration Keys:</strong>
                <ul style="margin: 5px 0; padding-left: 20px;">
                    <li>Generate keys with optional expiration</li>
                    <li>Keys are one-time use only</li>
                    <li>Track who used each key</li>
                </ul>
            </div>
        </div>
    </div>
@endsection