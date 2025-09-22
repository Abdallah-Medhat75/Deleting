<h1>Purpose of this Repo</h1>
<p>Nowadays Apps relys heavily on small files, mostly classes, with large numbers, over 1000, so let's say you uploaded a project in a hosting, and let's say you want to delete what you uploaded because of a mistake</p>
<p>Normal deleting by FTP client like FileZilla would take 1 hour for example a very basic Laravel 12 project, without touching it yet, has about 8000 files naturally</p>
<p>The Process Takes That Much time Because the client on everyfile sends Request to the server to delete that file</p>
<p>So instead of deleting from the FTP client, have a script that runs of the server and deletes everything in the hosting, without needing requests, the server will do it himself, like if you deleting the file project manually from your PC</p>
<p>The differecne ? A Laravel Project I deleted took about 2.5 Hours to delete, but using the script it took only 15 Seconds</p>