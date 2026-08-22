function searchBooks(){

    let search=document.getElementById("searchInput").value;

    if(search==""){

        alert("Enter a book name");

        return;

    }

    fetch("search.php?q="+search)

    .then(response=>response.json())

    .then(data=>{

        displayBooks(data.items);

    });

}

function displayBooks(books){

    let output="";

    books.forEach(book=>{

        let info=book.volumeInfo;

        let image="https://via.placeholder.com/150x220";

        if(info.imageLinks){
            image=info.imageLinks.thumbnail;
        }

        let author="Unknown";

        if(info.authors){
            author=info.authors.join(", ");
        }

        output+=`

        <div class="col-md-3 mb-4">

            <div class="card h-100">

                <img src="${image}" class="card-img-top">

                <div class="card-body">

                    <h6>${info.title}</h6>

                    <p>${author}</p>

                    <button
                    class="btn btn-primary w-100">

                    View Details

                    </button>

                </div>

            </div>

        </div>

        `;

    });

    document.getElementById("bookContainer").innerHTML=output;

}