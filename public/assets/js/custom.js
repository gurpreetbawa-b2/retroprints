function setClipboard(text) {
    if (navigator.clipboard) {
        // Modern clipboard API
        navigator.clipboard.writeText(text).then(function() {
            alert(text + ' Link copied to clipboard!');
        }, function(err) {
            console.error('Could not copy text: ', err);
            alert('Failed to copy link.');
        });
    } else {
        // Fallback for older browsers
        var textarea = document.createElement("textarea");
        textarea.value = text;
        textarea.style.position = "fixed";  // Prevent scrolling to bottom
        document.body.appendChild(textarea);
        textarea.focus();
        textarea.select();
        try {
            document.execCommand('copy');
            alert(text + ' Link copied to clipboard!');
        } catch (err) {
            console.error('Fallback: Could not copy text', err);
            alert('Failed to copy link.');
        }
        document.body.removeChild(textarea);
    }
}

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.all-archieve-st-btn').forEach(function(button) {
        button.addEventListener('click', function() {
            var status = this.getAttribute('data-status');
            setAllStatus(status);
        });
    });
});

function setAllStatus(status){
    return
    $.ajax({
        url: "{{ route('admin.setAllStatus') }}",
        type: "POST",
        data:{
            status: status,
            currentUrl: window.location.href
        },
        success:function(response){
            console.log(response);
            alert('Status updated successfully!');
        },
        error:function(error){
            console.log(error);
            alert('Error occurred while updating status.');
        }
    });
}
