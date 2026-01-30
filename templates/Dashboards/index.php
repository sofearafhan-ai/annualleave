<?php
/**
 * @var \App\View\AppView $this
 */
use Cake\Routing\Router;


echo $this->Html->css('select2/css/select2.css');
echo $this->Html->script('select2/js/select2.full.min.js');
echo $this->Html->css('jquery.datetimepicker.min.css');
echo $this->Html->script('jquery.datetimepicker.full.js');
?>

<div class="row text-body-secondary">
    <div class="col-10">
        <h1 class="my-0 page_title"><?= 'Dashboards' ?></h1>
        <h6 class="sub_title text-body-secondary"><?= 'Company Events' ?></h6>
    </div>
</div>
<div class="line mb-4"></div>

<div class="row">

    <div class="col-md-9">
        <div class="card bg-body-tertiary border-0 shadow mb-4">
            <div class="card-body">
                <div class="card-title mb-3 fs-5 fw-bold">Events List</div>
				
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-bordered align-middle" id="eventTable">
                        <thead class="text-center">
                            <tr>
                            <th style="width: 5%;">No</th>
                            <th style="width: 35%;">Event Name</th>
                            <th style="width: 15%;">Date</th>
                            <th style="width: 10%;">Status</th>
                            <th style="width: 15%;">Countdown</th>
                            <th style="width: 20%;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="eventList" class="text-center"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

	  <div class="modal" id="bootstrapModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <i class="fa-regular fa-circle-xmark fa-6x text-danger mb-3"></i>
                    <p id="confirmMessage"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="ok">OK</button>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-body-tertiary border-0 shadow mb-4">
            <div class="card-body">
                <div class="card-title mb-0">Upcoming Events</div>
                <div class="line mb-3"></div>
                <div class="d-flex gap-2 mb-3 flex-wrap">
                    <input type="text" id="eventName" class="form-control" placeholder="Event name">
                    <input type="date" id="eventDate" class="form-control">
                    <button type="button" class="btn btn-primary" onclick="addEvent()">Add</button>
                </div>
			</div>
		</div>
	</div>

</div>


<script>
let events = JSON.parse(localStorage.getItem("events")) || [];
let deleteIndex = null;

function addEvent() {
    const name = document.getElementById("eventName").value.trim();
    const date = document.getElementById("eventDate").value;
    if (!name || !date) return alert("Please enter event name and date.");

    events.push({ name, date });
    localStorage.setItem("events", JSON.stringify(events));
    document.getElementById("eventName").value = "";
    document.getElementById("eventDate").value = "";
    renderEvents();
}

function renderEvents() {
    const tbody = document.getElementById("eventList");
    tbody.innerHTML = "";
    events.sort((a, b) => new Date(a.date) - new Date(b.date));

    events.forEach((event, index) => {
        const eventDate = new Date(event.date);
        const now = new Date();
        const diff = eventDate - now;

        let status = diff > 0 ? "Upcoming" : "Passed";
        let countdown = diff > 0
            ? Math.floor(diff / (1000 * 60 * 60 * 24)) + " days"
            : "Event passed";

        const tr = document.createElement("tr");
        tr.innerHTML = `
            <td>${index + 1}</td>
            <td>${event.name}</td>
            <td>${event.date}</td>
            <td><span class="badge ${status === 'Upcoming' ? 'bg-success' : 'bg-secondary'}">${status}</span></td>
            <td>${countdown}</td>
            <td><button class="btn btn-sm btn-danger" onclick="confirmDelete(${index})">Delete</button></td>
        `;
        tbody.appendChild(tr);
    });
}

function confirmDelete(index) {
    deleteIndex = index;
    new bootstrap.Modal(document.getElementById('bootstrapModal')).show();
}

document.getElementById("ok").addEventListener("click", function() {
    if (deleteIndex !== null) {
        events.splice(deleteIndex, 1);
        localStorage.setItem("events", JSON.stringify(events));
        renderEvents();
        deleteIndex = null;
        bootstrap.Modal.getInstance(document.getElementById('bootstrapModal')).hide();
    }
});

renderEvents();
setInterval(renderEvents, 60000);
</script>