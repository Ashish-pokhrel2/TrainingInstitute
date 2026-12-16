# Workshop 5 Report: Search and Pagination

**Branch:** `Workshop5` (from `Workshop4`)

## What was implemented

**Course search.** The courses page has a search box and the table body has the id `course-results`. A new authenticated route, `GET /courses/search`, is registered before the resource route so it is not read as `/courses/{course}`. `CourseController::search()` reads the `search` parameter and returns JSON. Normal users search only their own courses (`$user->courses()`), while admins search all courses. The name filter uses `LIKE`, with `%` and `_` escaped. JavaScript uses `fetch` and rebuilds the rows with `buildTableRow()`. Input is debounced by 300 ms, and an `AbortController` cancels the previous request. Failed responses and network errors show an error message, and cancelled requests are ignored.

**Student pagination and search.** `StudentController::index()` now only returns the view. `GET /students/data` (`students.data`, also placed before the resource route) searches name and email and paginates 10 per page using `skip()` and `take()`. It returns `{students, current_page, last_page}`. The page loads page 1 with `fetch` on `DOMContentLoaded`. Previous and Next buttons are disabled on the first and last page, and the current page is shown. Search is debounced, always restarts at page 1, and aborts earlier requests.

**Fixes to the handout code.** `renderStudents()` returned `undefined` when there were no results, so it now returns the "No students found." row. User text is HTML-escaped before it goes into the table, which prevents XSS. I added a CSRF meta tag to the layout and kept the Delete and Active columns that the handout's row builders left out.

## Testing

Automated tests (`tests/Feature/SearchPaginationTest.php`, 13 tests passing overall):
- Course search returns only matching courses and is limited to the owner. An admin sees every user's matches. A search with no matches returns an empty list.
- Both new endpoints return 401 to unauthenticated users.
- `/students` returns the page without student rows. With 23 students, `/students/data` gives 10 per page and `last_page` of 3, page 3 has 3 rows, search narrows the results, and an unmatched search returns none.

Manual checklist (screenshots to attach): initial load, course search, empty results, clearing the search, debounce and aborted requests in the browser Network tab, Next and Previous, button disabling, student search resetting to page 1, and the error message with the server stopped.
