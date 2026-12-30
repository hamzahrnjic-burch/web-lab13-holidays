// Calls OUR endpoint (never the public API directly) and shows the result.
function loadHolidays() {
  $("#error").addClass("d-none");

  $.ajax({
    url: "api/holidays.php", // relative URL: works locally and live
    data: { country: $("#country").val(), year: $("#year").val() },
    dataType: "json"
  }).done(function (data) {
    $("#title").text(data.country + " " + data.year + ". – broj praznika: " + data.count);
    $("#list").empty();
    data.holidays.forEach(function (h) {
      var item = $('<li class="list-group-item d-flex justify-content-between"></li>');
      // .text() (not .html()) so data can never inject HTML into the page
      $("<span>").text(h.name + (h.national ? "" : " (dio države)")).appendTo(item);
      $('<span class="text-muted">').text(formatDate(h.date) + " " + h.day).appendTo(item);
      $("#list").append(item);
    });
  }).fail(function (xhr) {
    var message = (xhr.responseJSON && xhr.responseJSON.message) || "Greška na serveru.";
    $("#title").text("");
    $("#list").empty();
    $("#error").text(message).removeClass("d-none");
  });
}

// "2027-01-01" -> "01.01.2027."
function formatDate(date) {
  return date.split("-").reverse().join(".") + ".";
}

$("#holidayForm").on("submit", function (e) {
  e.preventDefault(); // no page reload
  loadHolidays();
});

loadHolidays();
