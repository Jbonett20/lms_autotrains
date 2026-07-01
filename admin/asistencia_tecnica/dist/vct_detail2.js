var CameraMov;
var SAMPLE_SERVER_BASE_URL = 'https://www.gmacademy.co/assets/vct/'


var apiKey = '46054122', // identificador tokbox

    //sessionId = '2_MX40NjA1NDEyMn5-MTUzODYxNjUxMDM3OX5MZXhuL0d1eUZBQk44T0dSTzdNTXZkR1h-fg';
    sessionId = '2_MX40NjA1NDEyMn5-MTU0NDAxNzExODAwOX5jTVgrL0N6dlRsblFFMEFkK1hRVHNTRGx-fg';
token = 'T1==cGFydG5lcl9pZD00NjA1NDEyMiZzaWc9Mzg3ZjgzMDRmMmU1ZmU0NjZjMzk0YzU0Y2ExZjFmMDU3MDMzNWE3NDpzZXNzaW9uX2lkPTJfTVg0ME5qQTFOREV5TW41LU1UVTBOREF4TnpFeE9EQXdPWDVqVFZnckwwTjZkbFJzYmxGRk1FRmtLMWhSVkhOVFJHeC1mZyZjcmVhdGVfdGltZT0xNTQ0MDE3MTI4Jm5vbmNlPTAuMTM0ODY5MjQ4NjYyOTMxMjYmcm9sZT1wdWJsaXNoZXImZXhwaXJlX3RpbWU9MTU0NjYwOTEyOCZpbml0aWFsX2xheW91dF9jbGFzc19saXN0PQ=='; // T1==cGFydG5lcl9pZD00NjA1NDEyMiZzaWc9NjE1ZTQ3MDVjMWU3YjJjN2MwZDcwNjhjMmI4YmMyODE5ZjFjNjlmMjpzZXNzaW9uX2lkPTJfTVg0ME5qQTFOREV5TW41LU1UVXlNek0yTmpVeE5UTXpNbjVhVVZaa1pETTBRMVUwVlhReGRHdGFSSE5tVDAxcGFHVi1mZyZjcmVhdGVfdGltZT0xNTIzMzY2NTMyJm5vbmNlPTAuODM5MjEzNDgyOTA2NzY4NiZyb2xlPXB1Ymxpc2hlciZleHBpcmVfdGltZT0xNTI1OTU4NTMyJmluaXRpYWxfbGF5b3V0X2NsYXNzX2xpc3Q9
// Replace this with the ID for your Chrome screen-sharing extension, which you can
// get at chrome://extensions/:
var extensionId = 'ijgfggkmnahehfeimghpomadjmmkiphd';
// If you register your domain with the the Firefox screen-sharing whitelist, instead of using
// a Firefox screen-sharing extension, set this to the Firefox version number, such as 36, in which
// your domain was added to the whitelist:
var ffWhitelistVersion; // = '36';
var session = OT.initSession(apiKey, sessionId);
session.connect(token, function(error) {
    if (error) {
        console.log('Error connecting to session: ' + error.message);
        return;
    }


    if ($('#agente_actual').html() == 7195) {
        // publish a stream using the camera and microphone:
        var publisher = OT.initPublisher('agente', {
            insertMode: "append",
            name: 'Vista en Taller',
            width: '100px',
            height: '100px'
        });
        session.publish(publisher);
    } else {
        // publish a stream using the camera and microphone:
        var publisher = OT.initPublisher('tecnico', {
            insertMode: "append",
            name: 'Vista en Taller',
            width: '100%',
            height: '100%'
        });
        session.publish(publisher);
    }

});

session.on('streamCreated', function(event) {
    // if (event.stream.videoType === 'screen') {
    //     // This is a screen-sharing stream published by another client
    //     var subOptions = {
    //         insertMode: "append",
    //         width: '900px',
    //         height: '600px'
    //     };
    //     session.subscribe(event.stream, 'screen-subscriber', subOptions);
    // } else {
    //     // This is a stream published by another client using the camera and microphone
    //     session.subscribe(event.stream, 'tecnico', {
    //         insertMode: "append",
    //         name: 'Transmisión VCT',
    //         width: '100%',
    //         height: '100%'
    //     });
    // }


    if ($('#agente_actual').html() == 7195) {
        // This is a stream published by another client using the camera and microphone
        session.subscribe(event.stream, 'tecnico', {
            insertMode: "append",
            name: 'Vista en Taller',
            width: '100%',
            height: '100%'
        });
    } else {
        // publish a stream using the camera and microphone:
        session.subscribe(event.stream, 'agente', {
            insertMode: "append",
            name: 'Vista en Taller',
            width: '100%',
            height: '100%'
        });
    }
});

// function startArchive(){
// $.post(SAMPLE_SERVER_BASE_URL + '/start/' + sessionId);
// $('#StartBTN').hide();
// $('#StopBTN').show();
// }
// function stopArchive(){
// $.post(SAMPLE_SERVER_BASE_URL + '/stop/' + archiveID);
// $('#StopBTN').hide();
// $('#StartBTN').show();
// }
// function CambiaDrag(){
// clearInterval(CameraMov);
// if($('#camera-publisher').length){
// $('#camera-publisher').draggable();
// }
// if($('#camera-subscriber').length){
// $('#camera-subscriber').draggable();

// }
// console.log("camera draggablle");
// }