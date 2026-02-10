<x-app-layout>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Books</h1>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if (session('success'))
                        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded mb-4">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- Add New Book Button -->
                    <div class="mb-6 flex justify-end">
                        <a href="{{ route('books.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
                            <i class="fas fa-plus mr-2"></i> Add New Book
                        </a>
                    </div>

                    @if($books->count() > 0)
                        <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                            <table class="min-w-full divide-y divide-gray-300">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cover</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($books as $book)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($book->cover_image)
                                                    <img src="{{ asset('storage/' . $book->cover_image) }}" 
                                                         alt="{{ $book->title }}" 
                                                         class="h-12 w-12 rounded object-cover">
                                                @else
                                                    <div class="h-12 w-12 bg-gray-200 rounded flex items-center justify-center text-gray-500 text-xs">
                                                        No Cover
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $book->title }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-500">{{ \Illuminate\Support\Str::limit($book->description, 50) }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex space-x-2">
                                                    <a href="{{ route('books.show', $book) }}" 
                                                       class="text-blue-600 hover:text-blue-900">
                                                        <i class="fas fa-eye mr-1"></i> View
                                                    </a>
                                                    <a href="{{ route('books.edit', $book) }}" 
                                                       class="text-yellow-600 hover:text-yellow-900">
                                                        <i class="fas fa-edit mr-1"></i> Edit
                                                    </a>
                                                    <button class="text-green-600 hover:text-green-900" 
                                                            onclick="assignBook({{ $book->id }})">
                                                        <i class="fas fa-user-plus mr-1"></i> Assign
                                                    </button>
                                                    <button class="text-red-600 hover:text-red-900" 
                                                            onclick="deleteBook({{ $book->id }}, '{{ $book->title }}')">
                                                        <i class="fas fa-trash mr-1"></i> Delete
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-12">
                            <i class="fas fa-book text-6xl text-gray-300 mb-4"></i>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No books created yet</h3>
                            <p class="text-gray-500 mb-6">Start by creating your first book using the button above.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Assignment Modal -->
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
                    <input type="hidden" id="bookId" name="book_id">
                    <input type="hidden" id="student_id" name="student_id">
                </form>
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
    $('#bookId').val(bookId);
    
    // Load students with assignment status via AJAX
    $.get('/api/students/with-status/' + bookId, function(data) {
        allStudents = data.students;
        renderStudentsList(allStudents);
    });
    
    // Show modal
    $('#assignBookModal').removeClass('hidden');
}

function renderStudentsList(students) {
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
            location.reload();
        } else {
            alert('Error: ' + (response.message || 'Unknown error'));
        }
    })
    .fail(function(xhr) {
        if (xhr.status === 404) {
            alert('Book not found or already deleted. Refreshing the page...');
            location.reload();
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
    </div>
</x-app-layout>
