   <?php
            // ⚡ CONFIGURATION
            $apiKey = "AIzaSyCOIoNMROBbQ_KKdRVhUkTAVTsrftt3kvs";
            $channelId = "UCsyEEEZal6Js-GfbdX0209g"; // ← correct channel ID
            $cacheFile = "youtube_cache.json";
            $cacheTime = 3600; // 1 hour

            // 🔹 STEP 1: Check Cache
            if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < $cacheTime) {
               $response = file_get_contents($cacheFile);
            } else {
               $url = "https://www.googleapis.com/youtube/v3/search?key=$apiKey&channelId=$channelId&part=snippet,id&order=date&maxResults=20";
               $response = file_get_contents($url);
               file_put_contents($cacheFile, $response);
            }

            // 🔹 STEP 2: Decode Response
            $data = json_decode($response, true);

            // 🔹 STEP 3: Display Videos in Grid
            echo '<div style="display:flex; flex-wrap:wrap; justify-content:center;">';

            foreach ($data['items'] as $item) {
               if ($item['id']['kind'] == "youtube#video") {
                  $videoId = $item['id']['videoId'];
                  $title = htmlspecialchars($item['snippet']['title'], ENT_QUOTES);

                  echo '
                  <div style="width:300px; margin:10px; text-align:center;">
                        <iframe width="100%" height="560"
                           src="https://www.youtube.com/embed/'.$videoId.'"
                           frameborder="0" allowfullscreen>
                        </iframe>
                        <p>'.$title.'</p>
                  </div>';
               }
            }

            echo '</div>';

            // 🔹 STEP 4: “View More” Link
            echo '<div style="text-align:center; margin-top:20px;">
                  <a href="https://www.youtube.com/@pawankrishnaofficial5548" target="_blank" style="font-size:18px; text-decoration:none; color:#FF0000;">
                        View More on YouTube
                  </a>
                  </div>';
       ?>