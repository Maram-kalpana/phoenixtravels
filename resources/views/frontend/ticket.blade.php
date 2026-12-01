@extends('layouts.web')

@section('title', 'Phoenix Tours & Travels - Booking Confirmed')

@section('content')

<div class="container pb-5" style="padding-top: 190px;">

    <div class="text-center mb-4">
        <div style="
            width:70px;
            height:70px;
            margin:0 auto 15px;
            border-radius:50%;
            background:#198754;
            color:#fff;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:35px;
        ">
            ✓
        </div>

        <h2 class="fw-bold">Booking Confirmed</h2>

        <p class="text-muted">
            Your bus ticket has been booked successfully.
        </p>
    </div>

    <div id="ticketContainer">

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">

                <div id="loadingMessage" class="text-center py-4">
                    <div class="spinner-border text-primary mb-3"></div>
                    <p class="mb-0">Loading ticket details...</p>
                </div>

                <div id="ticketContent" style="display:none;">

                    <div class="row mb-4">

                        <div class="col-md-6">
                            <small class="text-muted">Ticket Number</small>
                            <h5 id="ticketNumber" class="fw-bold mb-0"></h5>
                        </div>

                        <div class="col-md-6 text-md-end mt-3 mt-md-0">
                            <small class="text-muted">PNR Number</small>
                            <h5 id="pnrNumber" class="fw-bold mb-0"></h5>
                        </div>

                    </div>

                    <hr>

                    <div class="row mb-4">

                        <div class="col-md-6">
                            <small class="text-muted">From</small>
                            <h5 id="source" class="fw-bold"></h5>
                        </div>

                        <div class="col-md-6 text-md-end mt-3 mt-md-0">
                            <small class="text-muted">To</small>
                            <h5 id="destination" class="fw-bold"></h5>
                        </div>

                    </div>

                    <div class="row mb-4">

                        <div class="col-md-4">
                            <small class="text-muted">Journey Date</small>
                            <p id="journeyDate" class="fw-semibold mb-0"></p>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted">Bus</small>
                            <p id="busName" class="fw-semibold mb-0"></p>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted">Status</small>
                            <p id="ticketStatus" class="fw-semibold text-success mb-0"></p>
                        </div>

                    </div>

                    <hr>

                    <h5 class="fw-bold mb-3">Passenger Details</h5>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Gender</th>
                                    <th>Age</th>
                                    <th>Seat</th>
                                </tr>
                            </thead>

                            <tbody id="passengerTableBody">
                            </tbody>
                        </table>
                    </div>

                    <hr>

                    <div class="row">

                        <div class="col-md-6">
                            <small class="text-muted">Email</small>
                            <p id="contactEmail" class="mb-2"></p>

                            <small class="text-muted">Phone</small>
                            <p id="contactPhone" class="mb-0"></p>
                        </div>

                        <div class="col-md-6 text-md-end mt-3 mt-md-0">
                            <small class="text-muted">Booking Reference</small>
                            <p id="bookingReference" class="fw-bold"></p>

                            <small class="text-muted">Payment ID</small>
                            <p id="paymentId" class="mb-0"></p>
                        </div>

                    </div>

                    <div class="text-center mt-4">

    <button
        type="button"
        id="printTicket"
        class="btn btn-primary me-2">
        Print Ticket
    </button>

    <button
        type="button"
        id="cancelTicketBtn"
        class="btn btn-danger me-2">
        Cancel Ticket
    </button>

    <a
        href="{{ route('bus.list') }}"
        class="btn btn-outline-secondary">
        Book Another Bus
    </a>

    <div id="cancelResult" class="mt-4 text-start" style="display:none;"></div>

</div>
                </div>

                <div
                    id="errorMessage"
                    class="alert alert-danger"
                    style="display:none;">
                </div>

            </div>
        </div>

    </div>

</div>

@endsection


@section('script')

<script>

$(document).ready(function () {

    console.log('Ticket page loaded.');

    /*
     * Data saved after successful Razorpay + eTravos BOOK
     */
    const serverBookingData =
    @json(session('etravos_booking'));

const bookingDataRaw =
    sessionStorage.getItem('bookingData');

    /*
     * Optional older ticket data
     */
    const ticketDataRaw =
        sessionStorage.getItem('ticketData');

    /*
     * Booking information saved during block/payment
     */
    const bookingBlockDataRaw =
        sessionStorage.getItem('bookingBlockData');

    /*
     * Passenger information
     */
    const passengersRaw =
        sessionStorage.getItem('passengers');

    const bookingEmail =
        sessionStorage.getItem('bookingEmail') || '';

    const bookingPhone =
        sessionStorage.getItem('bookingPhone') || '';

    const paymentId =
        sessionStorage.getItem('razorpayPaymentId') || '';

    let bookingData = null;
    let ticketData = null;
    let bookingBlockData = null;
    let passengers = [];
/*
 * Prefer Laravel session data because it comes
 * directly from the successful eTravos booking.
 */
if (
    serverBookingData &&
    serverBookingData.tktNo
) {

    bookingData = serverBookingData;

    console.log(
        'Booking data from Laravel session:',
        bookingData
    );

}
    /*
     * Parse bookingData
     */
    /*
 * Use sessionStorage only as fallback.
 */
if (!bookingData) {

    try {

        if (bookingDataRaw) {

            bookingData =
                JSON.parse(bookingDataRaw);

            console.log(
                'Booking data from sessionStorage:',
                bookingData
            );

        }

    } catch (error) {

        console.error(
            'Failed to parse bookingData:',
            error
        );

    }

}


    /*
     * Parse old ticketData if available
     */
    try {

        if (ticketDataRaw) {

            ticketData =
                JSON.parse(ticketDataRaw);

            console.log(
                'ticketData:',
                ticketData
            );
        }

    } catch (error) {

        console.error(
            'Failed to parse ticketData:',
            error
        );

    }


    /*
     * Parse block data
     */
    try {

        if (bookingBlockDataRaw) {

            bookingBlockData =
                JSON.parse(
                    bookingBlockDataRaw
                );

        }

    } catch (error) {

        console.error(
            'Failed to parse bookingBlockData:',
            error
        );

    }


    /*
     * Parse passengers
     */
    try {

        if (passengersRaw) {

            passengers =
                JSON.parse(passengersRaw);

        }

    } catch (error) {

        console.error(
            'Failed to parse passengers:',
            error
        );

    }


    /*
     * IMPORTANT
     *
     * The current payment success response
     * stores the ticket number directly in
     * bookingData.tktNo
     */
    if (bookingData && bookingData.tktNo) {

        console.log(
            'Confirmed booking found:',
            bookingData
        );

        /*
         * Hide loading
         */
        $('#loadingMessage').hide();

        /*
         * Show ticket content
         */
        $('#ticketContent').show();


        /*
         * Ticket number
         */
        $('#ticketNumber').text(
            bookingData.tktNo || 'N/A'
        );


        /*
         * PNR
         */
        $('#pnrNumber').text(
            bookingData.pnrNo ||
            bookingData.tktNo ||
            'N/A'
        );


        /*
         * Booking reference
         */
        $('#bookingReference').text(
            bookingData.refNo || 'N/A'
        );


        /*
         * Status
         */
        $('#ticketStatus').text(
            bookingData.status ||
            'CONFIRMED'
        );


        /*
         * Payment ID
         */
        $('#paymentId').text(
            paymentId || 'N/A'
        );


        /*
         * Contact information
         */
        $('#contactEmail').text(
            bookingEmail || '-'
        );

        $('#contactPhone').text(
            bookingPhone || '-'
        );


        /*
         * Try to get journey information
         * from block data if available.
         */
        
        
        /*
         * Display journey details
         */
        let selectedBus = {};

        try {
            selectedBus = JSON.parse(
                sessionStorage.getItem('selectedBus') || '{}'
            );
        } catch (error) {
            console.error('Selected bus data error:', error);
        }

        const block = bookingBlockData || {};
        const blockData = block.data || block;
        const blockTrip = blockData.trips?.[0] || {};
        const selectedTrip = selectedBus.trip || selectedBus;

        console.log('Journey details diagnostic:', {
            blockKeys: Object.keys(block),
            blockDataKeys: Object.keys(blockData),
            blockTripKeys: Object.keys(blockTrip),
            selectedBusKeys: Object.keys(selectedBus)
        });

        const source =
            block.source ||
            block.src ||
            block.from ||
            block.fromCity ||
            blockData.src ||
            blockData.source ||
            blockTrip.src ||
            blockTrip.source ||
            selectedTrip.src ||
            selectedTrip.source ||
            selectedTrip.origin ||
            selectedTrip.fromCity ||
            selectedTrip.from ||
            '-';

        const destination =
            block.destination ||
            block.dst ||
            block.to ||
            block.toCity ||
            blockData.dst ||
            blockData.destination ||
            blockTrip.dst ||
            blockTrip.destination ||
            selectedTrip.dst ||
            selectedTrip.destination ||
            selectedTrip.toCity ||
            selectedTrip.to ||
            '-';
let searchParams = {};
let seatLayoutData = {};

try {
    searchParams = JSON.parse(sessionStorage.getItem('searchParams') || '{}');
} catch (e) {}

try {
    seatLayoutData = JSON.parse(sessionStorage.getItem('seatLayoutData') || '{}');
} catch (e) {}

function parseDate(value) {
    if (!value) return null;

    // dd-mm-yyyy (the format your search sends)
    const dmy = /^(\d{2})-(\d{2})-(\d{4})$/.exec(value);
    if (dmy) return new Date(+dmy[3], +dmy[2] - 1, +dmy[1]);

    const d = new Date(value);
    return isNaN(d.getTime()) ? null : d;
}

const rawJourneyDate =
    seatLayoutData.summary?.doj ||
    searchParams.departure_date ||
    blockTrip.doj ||
    block.doj ||
    selectedTrip.doj ||
    selectedTrip.bus_start_time ||
    '';

const parsedDate = parseDate(rawJourneyDate);

const journeyDate = parsedDate
    ? parsedDate.toLocaleDateString('en-IN', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
    })
    : (rawJourneyDate || '-');

        const busName =
            block.busName ||
            block.name ||
            blockData.busName ||
            blockTrip.busName ||
            blockTrip.name ||
            selectedTrip.busName ||
            selectedTrip.name ||
            selectedTrip.operatorName ||
            selectedTrip.travelsName ||
            '-';

        $('#source').text(source);
        $('#destination').text(destination);
        $('#journeyDate').text(journeyDate);
        $('#busName').text(busName);

        /*
         * Render passengers
         */
        renderPassengers(passengers);


    } else if (ticketData) {

        /*
         * Fallback for older ticketData format
         */
        console.log(
            'Using ticketData fallback.'
        );

        $('#loadingMessage').hide();

        $('#ticketContent').show();

        populateTicket(ticketData);


    } else {

        /*
         * No booking information found
         */
        showError(
            'Booking information was not found. Please return to the booking page and try again.'
        );

        console.error(
            'No bookingData or ticketData found in sessionStorage.'
        );

    }


    /*
     * Print ticket
     */
    $('#printTicket').on(
        'click',
        function () {

            window.print();

        }
    );
    /*
     * ===== NEW: Cancel ticket =====
     */
    $('#cancelTicketBtn').on('click', function () {

        if (!bookingData || !bookingData.tktNo) {
            alert('Ticket number not found.');
            return;
        }

        if (!confirm('Cancel ticket ' + bookingData.tktNo + '? This cannot be undone.')) {
            return;
        }

        const $btn = $(this);
        $btn.prop('disabled', true).text('Cancelling...');

        $.ajax({
            url: "{{ route('bus.cancel') }}",
            type: 'POST',
            data: {
                _token: "{{ csrf_token() }}",
                tktNo: bookingData.tktNo
                // for a partial cancel add: seats: ['U1B']
            },
            success: function (response) {

                console.log('Cancel response:', response);

                if (!response.success) {
                    alert(response.message || 'Cancellation failed.');
                    $btn.prop('disabled', false).text('Cancel Ticket');
                    return;
                }

                $('#ticketStatus')
                    .removeClass('text-success')
                    .addClass('text-danger')
                    .text('CANCELLED');

                $btn.text('Ticket Cancelled');

                $('#cancelResult')
                    .html(
                        '<div class="alert alert-warning mb-2">' +
                        'Cancellation processed. Full response from eTravos:' +
                        '</div>' +
                        '<pre class="bg-light p-3 border rounded" ' +
                        'style="max-height:300px; overflow:auto;">' +
                        escapeHtml(JSON.stringify(response.data || response, null, 2)) +
                        '</pre>'
                    )
                    .show();
            },
            error: function (xhr) {

                console.error('Cancel error:', xhr.responseJSON || xhr.responseText);

                let msg = 'Unable to cancel the ticket.';

                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }

                alert(msg);
                $btn.prop('disabled', false).text('Cancel Ticket');
            }
        });
    });


    /*
     * Populate ticket from eTravos ticket response
     */
    function populateTicket(ticket) {

        const ticketNumber =
            ticket.ticketNo ||
            ticket.tktNo ||
            ticket.ticketNumber ||
            '';

        const pnr =
            ticket.pnrNo ||
            ticket.pnr ||
            '';

        const bus =
            ticket.bus ||
            {};

        const summary =
            ticket.summary ||
            {};

        const contact =
            ticket.contact ||
            {};


        $('#ticketNumber').text(
            ticketNumber || 'N/A'
        );


        $('#pnrNumber').text(
            pnr || 'N/A'
        );


        $('#source').text(
            summary.src ||
            bus.src ||
            ticket.src ||
            '-'
        );


        $('#destination').text(
            summary.dst ||
            bus.dst ||
            ticket.dst ||
            '-'
        );


        $('#journeyDate').text(
            summary.doj ||
            ticket.doj ||
            ticket.journeyDate ||
            '-'
        );


        $('#busName').text(
            bus.name ||
            ticket.busName ||
            '-'
        );


        $('#ticketStatus').text(
            ticket.status ||
            'CONFIRMED'
        );


        $('#contactEmail').text(
            contact.email ||
            ticket.email ||
            bookingEmail ||
            '-'
        );


        $('#contactPhone').text(
            contact.phone ||
            ticket.phone ||
            bookingPhone ||
            '-'
        );


        $('#bookingReference').text(
            ticket.refNo ||
            (bookingData && bookingData.refNo) ||
            '-'
        );


        $('#paymentId').text(
            paymentId || '-'
        );


        let ticketPassengers =
            ticket.pax ||
            ticket.passengers ||
            [];


        if (
            !Array.isArray(ticketPassengers) ||
            ticketPassengers.length === 0
        ) {

            ticketPassengers =
                passengers;

        }


        renderPassengers(
            ticketPassengers
        );

    }


    /*
     * Render passengers
     */
    function renderPassengers(
        passengerList
    ) {

        const tbody =
            $('#passengerTableBody');

        tbody.empty();


        if (
            !Array.isArray(passengerList) ||
            passengerList.length === 0
        ) {

            tbody.append(`
                <tr>
                    <td colspan="5"
                        class="text-center text-muted">
                        Passenger information not available.
                    </td>
                </tr>
            `);

            return;

        }


        passengerList.forEach(
            function (
                passenger,
                index
            ) {

                let seat = '';


                if (
                    Array.isArray(
                        passenger.seatIds
                    )
                ) {

                    seat =
                        passenger.seatIds.join(
                            ', '
                        );

                } else {

                    seat =
                        passenger.seatId ||
                        passenger.seat ||
                        '';

                }


                tbody.append(`
                    <tr>
                        <td>${index + 1}</td>

                        <td>${escapeHtml(
                            passenger.name || '-'
                        )}</td>

                        <td>${escapeHtml(
                            passenger.gender || '-'
                        )}</td>

                        <td>${escapeHtml(
                            passenger.age || '-'
                        )}</td>

                        <td>${escapeHtml(
                            seat || '-'
                        )}</td>
                    </tr>
                `);

            }
        );

    }


    /*
     * Show error
     */
    function showError(
        message
    ) {

        $('#loadingMessage').hide();

        $('#ticketContent').hide();

        $('#errorMessage')
            .text(message)
            .show();

    }


    /*
     * Prevent HTML injection
     */
    function escapeHtml(
        value
    ) {

        return String(value)
            .replace(
                /&/g,
                '&amp;'
            )
            .replace(
                /</g,
                '&lt;'
            )
            .replace(
                />/g,
                '&gt;'
            )
            .replace(
                /"/g,
                '&quot;'
            )
            .replace(
                /'/g,
                '&#039;'
            );

    }

});

</script>


@endsection


<style>

@media print {

    body * {
        visibility: hidden;
    }

    #ticketContainer,
    #ticketContainer * {
        visibility: visible;
    }

    #ticketContainer {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }

    #printTicket,
    #ticketContainer .btn {
        display: none !important;
    }

}

</style>