<x-app-layout>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(auth()->user()->role === 'teacher')
                <!-- Teacher Dashboard -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6">
                        <h3 class="text-lg font-medium mb-4">Welcome, {{ auth()->user()->name }}!</h3>
                        <p class="text-gray-600 mb-4">You are logged in as a <strong>Teacher</strong>.</p>
                        <div class="flex space-x-4">
                            <a href="{{ route('books.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                                <i class="fas fa-book"></i> Manage Books
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <!-- Student Dashboard -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium mb-4">Welcome, {{ auth()->user()->name }}!</h3>
                        <p class="text-gray-600 mb-6">You are logged in as a <strong>Student</strong>.</p>
                        
                        <h4 class="text-md font-medium mb-4">Your Assigned Books</h4>
                        
                        <div id="assignedBooks">
                            <div class="text-center py-8">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <p class="mt-2 text-gray-600">Loading your assigned books...</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @if(auth()->user()->role === 'student')
    <script>
    $(document).ready(function() {
        // Load assigned books via AJAX
        $.get('/api/my-books')
            .done(function(data) {
                let booksHtml = '';
                
                if (data.books.length > 0) {
                    booksHtml = '<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">';
                    
                    data.books.forEach(function(book) {
                        booksHtml += `
                            <div class="border rounded-lg hover:shadow-lg transition-shadow flex flex-col h-full">
                                <div class="p-4 flex flex-col h-full">
                                    <div class="mb-3 flex-shrink-0">
                                        ${book.cover_image ? 
                                            `<img src="/storage/${book.cover_image}" alt="${book.title}" class="w-full h-48 object-cover rounded">` :
                                            `<div class="bg-gray-200 w-full h-48 rounded flex items-center justify-center text-gray-500">
                                                <i class="fas fa-book text-3xl"></i>
                                            </div>`
                                        }
                                    </div>
                                    <h5 class="font-semibold mb-2">${book.title}</h5>
                                    <p class="text-gray-600 text-sm mb-3 flex-grow">${book.description.substring(0, 100)}...</p>
                                    <div class="text-xs text-gray-500 mb-3">
                                        <i class="fas fa-user"></i> ${book.teacher.name}
                                    </div>
                                    <a href="/books/${book.id}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-center w-full flex-shrink-0">
                                        <i class="fas fa-eye"></i> View Book
                                    </a>
                                </div>
                            </div>
                        `;
                    });
                    
                    booksHtml += '</div>';
                } else {
                    booksHtml = `
                        <div class="text-center py-8">
                            <i class="fas fa-book-open text-6xl text-gray-300 mb-4"></i>
                            <h5 class="text-xl font-medium text-gray-600 mb-2">No books assigned yet</h5>
                            <p class="text-gray-500">Your teacher will assign books to you soon.</p>
                        </div>
                    `;
                }
                
                $('#assignedBooks').html(booksHtml);
            })
            .fail(function(xhr) {
                console.error('API Error:', xhr);
                console.error('Response:', xhr.responseText);
                $('#assignedBooks').html(`
                    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded">
                        <i class="fas fa-exclamation-triangle mr-2"></i> 
                        Error loading books. Please refresh the page.
                        <br><small>Debug: ${xhr.status} - ${xhr.statusText}</small>
                    </div>
                `);
            });
    });
    </script>
    @endif
</x-app-layout>
