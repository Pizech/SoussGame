// grab ?data=... from URL
const params = new URLSearchParams(window.location.search);
const raw = params.get("data");
let arr, decoded; let i = 0, turn, turn2;
if (raw) {
    // decode and parse the JSON
    decoded = JSON.parse(decodeURIComponent(raw));

    // put hashom value inside the <p id="text">
    document.getElementById("text").textContent = decoded.hashom[decoded];

    //show in console for debugging
    console.log(decoded);
    document.getElementById("meme").textContent = decoded.meme;
    arr = decoded.ran;
}
function clicked()
{
    if (i < arr.length)
    {
        turn = decoded.players[arr[i]]
        turn2 = decoded.players[arr[i + 1]]
        if(i == arr.length - 1){turn2 = decoded.players[arr[0]]}
        i++;
        document.getElementById("img1").src = turn.player_pfp;
        document.getElementById("img2").src = turn2.player_pfp;
        document.getElementById("text").textContent = turn.player_name + " ask " + turn2.player_name;
        console.log("turn: " + turn.player_pfp + "turn2: " + turn2.player_pfp );
    }
    else
    {
        document.getElementById("text").textContent = "خلص الكلام";
    }


}