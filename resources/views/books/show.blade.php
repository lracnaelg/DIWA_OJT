<x-app-layout>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Book Details</h1>
            </div>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-medium text-gray-900">{{ $book->title }}</h3>
                <div>
                    @if(auth()->user()->role === 'teacher')
                        <a href="{{ route('books.edit', $book) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-blue-700 bg-white hover:bg-blue-50 mr-3">
                            <i class="fas fa-edit mr-2"></i> Edit Book
                        </a>
                        <button class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-red-700 bg-white hover:bg-red-50 mr-3" 
                                onclick="deleteBook({{ $book->id }}, '{{ $book->title }}')">
                            <i class="fas fa-trash mr-2"></i> Delete Book
                        </button>
                        <a href="{{ route('books.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                            <i class="fas fa-arrow-left mr-2"></i> Back to Books
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                            <i class="fas fa-arrow-left mr-2"></i> Back to Dashboard
                        </a>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="md:col-span-1">
                    @if($book->cover_image)
                        <img src="{{ asset('storage/' . $book->cover_image) }}" 
                             alt="{{ $book->title }}" 
                             class="w-full rounded-lg shadow-md">
                    @else
                        <div class="bg-gray-200 text-gray-500 rounded-lg flex items-center justify-center h-64">
                            <div class="text-center">
                                <i class="fas fa-book text-4xl mb-2"></i>
                                <div>No Cover</div>
                            </div>
                        </div>
                    @endif
                </div>
                
                <div class="md:col-span-3 flex flex-col h-full">
                    <div class="flex-grow">
                        <h4 class="text-lg font-medium text-gray-900 mb-4">Description</h4>
                        <p class="text-gray-600 mb-6">{{ $book->description }}</p>
                        
                        @if(auth()->user()->role === 'teacher')
                            <div class="mb-6">
                                <h6 class="text-sm font-medium text-gray-700 mb-3">Assigned to Students:</h6>
                                @if($book->students->count() > 0)
                                    <div class="space-y-2">
                                        @foreach($book->students as $student)
                                            <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                                                <div class="flex items-center">
                                                    <i class="fas fa-user mr-2 text-gray-500"></i>
                                                    <span class="text-gray-900">{{ $student->name }}</span>
                                                </div>
                                                <small class="text-gray-500">
                                                    Assigned: {{ $student->pivot->assigned_at ? \Carbon\Carbon::parse($student->pivot->assigned_at)->format('M d, Y') : 'N/A' }}
                                                </small>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-gray-500">No students assigned yet.</p>
                                @endif
                            </div>
                        @endif
                    </div>
                    
                    <!-- Bottom Section - Always at Bottom -->
                    <div class="mt-auto pt-6 border-t border-gray-200">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <h6 class="text-sm font-medium text-gray-700">Created by:</h6>
                                <p class="text-gray-600">
                                    <i class="fas fa-user mr-2"></i> {{ $book->teacher->name }}
                                </p>
                            </div>
                            <div>
                                <h6 class="text-sm font-medium text-gray-700">Created on:</h6>
                                <p class="text-gray-600">
                                    <i class="fas fa-calendar mr-2"></i> {{ $book->created_at->format('M d, Y') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Assignment Modal (for teachers) -->
@if(auth()->user()->role === 'teacher')
<div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden" id="assignBookModal">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-medium text-gray-900">Assign Book to Student</h3>
                <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="mt-2">
                <!-- Search Bar -->
                <div class="mb-4">
                    <input type="text" id="studentSearch" placeholder="Search students..." 
                           class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                <!-- Students List -->
                <div class="mb-4 max-h-60 overflow-y-auto border border-gray-200 rounded-md">
                    <div id="studentsList">
                        <!-- Students will be loaded via jQuery -->
                    </div>
                </div>
                
                <form id="assignBookForm">
                    <input type="hidden" id="bookId" name="book_id" value="{{ $book->id }}">
                    <input type="hidden" id="student_id" name="student_id">
                </form>
                
                <div class="bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded mb-4">
                    <small class="flex items-center">
                        <i class="fas fa-info-circle mr-2"></i> 
                        Students with "ASSIGNED" status cannot be selected again.
                    </small>
                </div>
            </div>
            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">Cancel</button>
                <button type="button" onclick="submitAssignment()" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Assign Book</button>
            </div>
        </div>
    </div>
</div>

<script>
let allStudents = [];

function assignBook(bookId) {
    console.log('Assigning book ID:', bookId);
    $('#bookId').val(bookId);
    
    // Load students with assignment status via AJAX
    $.get('/api/students/with-status/' + bookId, function(data) {
        console.log('API Response:', data);
        allStudents = data.students;
        renderStudentsList(allStudents);
    })
    .fail(function(xhr) {
        console.error('API Error:', xhr);
        alert('Error loading students: ' + xhr.responseJSON?.message || 'Unknown error');
    });
    
    // Show modal
    $('#assignBookModal').removeClass('hidden');
}

function renderStudentsList(students) {
    console.log('Rendering students:', students);
    let html = '';
    
    if (students.length === 0) {
        html = '<div class="p-4 text-center text-gray-500">No students found</div>';
    } else {
        students.forEach(function(student) {
            let statusBadge = student.is_assigned ? 
                '<span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">ASSIGNED</span>' : 
                '<span class="px-2 py-1 text-xs font-medium bg-gray-100 text-gray-800 rounded-full">NOT ASSIGNED</span>';
            
            let actionButton = student.is_assigned ? 
                `<button onclick="event.stopPropagation(); unassignStudent(${student.id}, '${student.name}')" 
                        class="px-2 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-full hover:bg-red-200">
                    <i class="fas fa-times mr-1"></i>Unassign
                </button>` : '';
            
            let disabledClass = student.is_assigned ? 'opacity-50 cursor-not-allowed' : 'hover:bg-gray-50 cursor-pointer';
            let clickAction = student.is_assigned ? 
                `onclick="unassignStudent(${student.id}, '${student.name}')"` : 
                `onclick="selectStudent(${student.id}, ${student.is_assigned})"`;
            
            html += `
                <div class="p-3 border-b border-gray-100 flex justify-between items-center ${disabledClass}" ${clickAction}>
                    <div class="flex items-center">
                        <i class="fas fa-user mr-2 text-gray-500"></i>
                        <span class="text-gray-900">${student.name}</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        ${statusBadge}
                        ${actionButton}
                    </div>
                </div>
            `;
        });
    }
    
    console.log('Generated HTML:', html);
    $('#studentsList').html(html);
}

function selectStudent(studentId, isAssigned) {
    if (isAssigned) {
        alert('This student is already assigned to this book.');
        return;
    }
    
    $('#student_id').val(studentId);
    
    // Update visual feedback
    $('#studentsList > div').removeClass('bg-blue-50 border-blue-200');
    $('#studentsList > div').each(function() {
        if ($(this).attr('onclick') && $(this).attr('onclick').includes(studentId)) {
            $(this).addClass('bg-blue-50 border-blue-200');
        }
    });
}

function unassignStudent(studentId, studentName) {
    if (!confirm(`Are you sure you want to unassign this book from ${studentName}?`)) {
        return;
    }
    
    let bookId = $('#bookId').val();
    
    $.ajax({
        url: `/api/books/${bookId}/unassign/${studentId}`,
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .done(function(response) {
        alert(response.message);
        // Refresh the students list
        $.get('/api/students/with-status/' + bookId, function(data) {
            allStudents = data.students;
            renderStudentsList(allStudents);
        });
    })
    .fail(function(xhr) {
        alert('Error: ' + xhr.responseJSON.message);
    });
}

function closeModal() {
    $('#assignBookModal').addClass('hidden');
    $('#studentSearch').val('');
    $('#student_id').val('');
}

function submitAssignment() {
    let bookId = $('#bookId').val();
    let studentId = $('#student_id').val();
    
    if (!studentId) {
        alert('Please select a student');
        return;
    }
    
    $.post('/books/' + bookId + '/assign', {
        student_id: studentId,
        _token: '{{ csrf_token() }}'
    })
    .done(function(response) {
        alert('Book assigned successfully!');
        closeModal();
        location.reload();
    })
    .fail(function(xhr) {
        alert('Error: ' + xhr.responseJSON.message);
    });
}

function deleteBook(bookId, bookTitle) {
    if (!confirm(`Are you sure you want to delete "${bookTitle}"?\n\nThis will also remove all assignments for this book.`)) {
        return;
    }
    
    $.ajax({
        url: `/books/${bookId}`,
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .done(function(response) {
        if (response.success) {
            alert(response.message);
            window.location.href = '/books';
        } else {
            alert('Error: ' + (response.message || 'Unknown error'));
        }
    })
    .fail(function(xhr) {
        if (xhr.status === 404) {
            alert('Book not found or already deleted. Redirecting to books list...');
            window.location.href = '/books';
        } else {
            alert('Error: ' + (xhr.responseJSON?.message || 'Unknown error occurred'));
        }
    });
}

// Search functionality
$(document).ready(function() {
    $('#studentSearch').on('input', function() {
        let searchTerm = $(this).val().toLowerCase();
        
        let filteredStudents = allStudents.filter(function(student) {
            return student.name.toLowerCase().includes(searchTerm);
        });
        
        renderStudentsList(filteredStudents);
    });
});
</script>
@endif
    </div>
</x-app-layout>
