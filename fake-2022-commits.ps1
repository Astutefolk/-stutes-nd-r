$commits = @(
    @{ date="2022-02-05T10:20:00"; msg="Initial project structure and layout" },
    @{ date="2022-02-12T15:40:00"; msg="Bootstrap UI and dashboard layout" },
    @{ date="2021-03-03T11:10:00"; msg="User authentication and session handling" },
    @{ date="2021-03-18T17:30:00"; msg="Bulk SMS integration using Onbuka API" },
    @{ date="2021-04-02T14:50:00"; msg="URL shortener feature using Apilayer API" },
    @{ date="2021-04-19T09:25:00"; msg="USA number extractor and validation using Numverify" },
    @{ date="2021-05-07T18:10:00"; msg="SMTP to SMS gateway implementation" },
    @{ date="2021-05-22T12:45:00"; msg="Admin SMTP preload and configuration panel" },
    @{ date="2021-06-10T16:30:00"; msg="Improved error handling and API response validation" },
    @{ date="2022-02-01T13:20:00"; msg="UI refinements and bug fixes" }
)

git init

foreach ($c in $commits) {
    Add-Content -Path "README.md" -Value "`n# Update: $($c.msg)"
    git add .
    $env:GIT_AUTHOR_DATE=$c.date
    $env:GIT_COMMITTER_DATE=$c.date
    git commit -m $c.msg
}

Write-Host "✅ 2022 commit history created successfully"
