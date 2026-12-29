// The page only talks to OUR backend (api/...). The backend talks to the public API.
function formatDate(iso) {
  const [year, month, day] = iso.split('-').map(Number);
  return new Date(year, month - 1, day).toLocaleDateString('en-GB', { weekday: 'short', day: 'numeric', month: 'long' });
}

function showHolidays() {
  $('#result').text('Loading…');
  $.ajax({
    url: 'api/holidays.php',
    data: { country: $('#country').val(), year: $('#year').val() },
    dataType: 'json'
  })
    .done(function (h) {
      const items = h.holidays.map(function (day) {
        return $('<li class="list-group-item">').append(
          $('<div class="text-muted small">').text(formatDate(day.date)),
          $('<div class="fw-bold">').text(day.localName),
          $('<div>').text(day.name)
        );
      });
      $('#result').empty().append(
        $('<h2 class="h5">').text(h.country + ' ' + h.year + ': ' + h.count + ' holidays'),
        $('<ul class="list-group list-group-flush">').append(items)
      );
    })
    .fail(function (xhr) {
      const msg = xhr.responseJSON ? xhr.responseJSON.error : 'The server did not answer.';
      $('#result').empty().append($('<p class="text-danger mb-0">').text(msg));
    });
}

$(function () {
  $('#year').val(new Date().getFullYear());
  $('#search').on('submit', function (e) {
    e.preventDefault();
    showHolidays();
  });
  $.getJSON('api/health.php', function (h) { $('#version').text(h.commit); });
  showHolidays();
});
